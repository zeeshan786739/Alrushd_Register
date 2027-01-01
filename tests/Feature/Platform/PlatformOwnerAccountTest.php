<?php

namespace Tests\Feature\Platform;

use App\Models\Admin;
use App\Models\Organization;
use App\Models\PlatformSetting;
use App\Models\SaasPlan;
use App\Models\SaasSubscription;
use App\Services\AdminAccessLinkMailer;
use App\Services\EmailMarketing\Delivery\DeliveryResult;
use App\Services\Platform\PlatformMailService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PlatformOwnerAccountTest extends TestCase
{
    use RefreshDatabase;

    private Admin $owner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = Admin::create([
            'name' => 'Platform Owner',
            'email' => 'owner@platform.test',
            'password' => Hash::make('old-password-123'),
            'is_platform_admin' => true,
        ]);
    }

    public function test_owner_can_open_the_security_page(): void
    {
        $this->actingAs($this->owner, 'admin')
            ->get(route('platform.security.edit'))
            ->assertOk()
            ->assertSee('Change password');
    }

    public function test_owner_can_change_their_password(): void
    {
        $this->actingAs($this->owner, 'admin')
            ->put(route('platform.security.update'), [
                'current_password' => 'old-password-123',
                'password' => 'brand-new-pass-456',
                'password_confirmation' => 'brand-new-pass-456',
            ])
            ->assertRedirect(route('platform.security.edit'))
            ->assertSessionHas('success');

        $this->assertTrue(Hash::check('brand-new-pass-456', $this->owner->fresh()->password));
    }

    public function test_wrong_current_password_is_refused(): void
    {
        $this->actingAs($this->owner, 'admin')
            ->from(route('platform.security.edit'))
            ->put(route('platform.security.update'), [
                'current_password' => 'not-my-password',
                'password' => 'brand-new-pass-456',
                'password_confirmation' => 'brand-new-pass-456',
            ])
            ->assertRedirect(route('platform.security.edit'))
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('old-password-123', $this->owner->fresh()->password));
    }

    public function test_new_password_must_be_confirmed_long_enough_and_different(): void
    {
        $this->actingAs($this->owner, 'admin');
        $send = fn (array $data) => $this->from(route('platform.security.edit'))
            ->put(route('platform.security.update'), ['current_password' => 'old-password-123'] + $data);

        $send(['password' => 'short', 'password_confirmation' => 'short'])->assertSessionHasErrors('password');
        $send(['password' => 'brand-new-pass-456', 'password_confirmation' => 'typo'])->assertSessionHasErrors('password');
        $send(['password' => 'old-password-123', 'password_confirmation' => 'old-password-123'])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('old-password-123', $this->owner->fresh()->password));
    }

    public function test_school_admins_cannot_open_the_owner_security_page(): void
    {
        $school = Organization::create(['name' => 'A school', 'slug' => 'a-school', 'is_active' => true]);
        $schoolAdmin = Admin::create([
            'name' => 'School Admin', 'email' => 'admin@school.test',
            'password' => Hash::make('x-password-123'), 'organization_id' => $school->id,
        ]);

        $this->actingAs($schoolAdmin, 'admin')->get(route('platform.security.edit'))->assertForbidden();
    }

    public function test_owner_reset_link_is_sent_with_the_platform_email_settings(): void
    {
        $this->mock(AdminAccessLinkMailer::class)->shouldNotReceive('sendPasswordReset');
        $this->mock(PlatformMailService::class, function ($mock) {
            $mock->shouldReceive('platformName')->andReturn('Enrolliq');
            $mock->shouldReceive('sendView')->once()
                ->withArgs(fn ($to, $subject, $view, $data) => $to === 'owner@platform.test'
                    && $view === 'emails.platform.password-reset'
                    && str_contains($data['resetUrl'], '/reset-password/'))
                ->andReturn(DeliveryResult::accepted('test'));
        });

        $this->post(route('admin.password.email'), ['email' => 'owner@platform.test'])->assertSessionHas('status');
    }

    public function test_reset_link_from_the_email_sets_the_owner_password(): void
    {
        $token = Password::broker('admins')->createToken($this->owner);

        $this->post(route('admin.password.update'), [
            'token' => $token,
            'email' => 'owner@platform.test',
            'password' => 'reset-pass-789!',
            'password_confirmation' => 'reset-pass-789!',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('reset-pass-789!', $this->owner->fresh()->password));
    }

    public function test_reset_email_renders(): void
    {
        $html = view('emails.platform.password-reset', [
            'platformName' => 'Enrolliq', 'supportEmail' => 'help@platform.test', 'loginUrl' => 'https://x.test/login',
            'name' => 'Platform Owner', 'resetUrl' => 'https://x.test/reset-password/abc', 'minutes' => 60,
        ])->render();

        $this->assertStringContainsString('https://x.test/reset-password/abc', $html);
        $this->assertStringContainsString('60 minutes', $html);
    }

    public function test_mrr_counts_only_billed_subscriptions(): void
    {
        $growth = SaasPlan::create(['name' => 'Growth', 'slug' => 'growth', 'price' => 99, 'currency' => 'usd', 'billing_interval' => 'month']);
        $yearly = SaasPlan::create(['name' => 'Yearly', 'slug' => 'yearly', 'price' => 240, 'currency' => 'usd', 'billing_interval' => 'year']);

        foreach ([['trialing', $growth], ['complimentary', $growth], ['active', $growth], ['past_due', $yearly], ['canceled', $growth]] as $i => [$status, $plan]) {
            $org = Organization::create(['name' => "School $i", 'slug' => "school-$i", 'is_active' => true]);
            SaasSubscription::create(['organization_id' => $org->id, 'saas_plan_id' => $plan->id, 'status' => $status]);
        }

        $this->actingAs($this->owner, 'admin')->get(route('platform.dashboard'))
            ->assertOk()
            ->assertViewHas('mrr', fn ($mrr) => abs($mrr - 119.0) < 0.001) // 99 monthly + 240/12
            ->assertViewHas('paidSubscriptions', 2);
    }

    public function test_settings_page_says_when_no_email_is_being_sent(): void
    {
        config(['mail.default' => 'log', 'sendgrid.api_key' => null]);

        $this->actingAs($this->owner, 'admin')->get(route('platform.settings.index'))
            ->assertOk()
            ->assertSee('Platform emails are not being sent.')
            ->assertSee('Not sending');
    }

    public function test_settings_show_only_the_end_of_the_saved_sendgrid_key(): void
    {
        $key = 'SG.abcdefghijklmnopqrstuv.ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdWXYZ';
        PlatformSetting::set('sendgrid_api_key', $key);

        $this->actingAs($this->owner, 'admin')->get(route('platform.settings.index'))
            ->assertOk()
            ->assertSee('…WXYZ')
            ->assertDontSee($key);
    }

    public function test_sendgrid_key_is_trimmed_and_checked_on_save(): void
    {
        $this->actingAs($this->owner, 'admin');

        $this->from(route('platform.settings.index'))
            ->put(route('platform.settings.update'), ['sendgrid_api_key' => 'not-a-key'])
            ->assertSessionHasErrors('sendgrid_api_key');

        $this->put(route('platform.settings.update'), ['sendgrid_api_key' => "  SG.abc_DEF-123.xyz  \n"])
            ->assertSessionHasNoErrors();
        $this->assertSame('SG.abc_DEF-123.xyz', PlatformSetting::get('sendgrid_api_key'));
    }
}
