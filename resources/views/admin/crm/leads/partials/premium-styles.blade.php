<style>
/* CRM Leads workspace — uses global AL-Rushd tokens from alrushad-overrides.css */
#crm-leads-page{
    font-family:var(--crm-font);
    color:var(--crm-text);
}

#crm-leads-page.crm-board-view .crm-list-only{display:none!important}
#crm-leads-page.crm-list-view .crm-board-only{display:none!important}

/* Metrics strip (inside workspace shell) */
#crm-leads-page .crm-leads-workspace{padding:0;border:0;border-radius:0;background:transparent;box-shadow:none}
#crm-leads-page .crm-metrics-strip{
    display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px 16px;
    margin:0;padding:14px 18px;border:0;border-bottom:1px solid var(--crm-border);border-radius:0;
    background:linear-gradient(135deg,rgba(15,39,74,.04),rgba(197,168,109,.08));
}
#crm-leads-page .crm-metrics-strip__items{display:flex;flex-wrap:wrap;align-items:center;gap:4px 0}
#crm-leads-page .crm-metrics-strip__item{
    display:inline-flex;align-items:baseline;gap:6px;padding:2px 10px;color:var(--crm-text-muted);
    font-size:var(--crm-text-sm);text-decoration:none;
}
#crm-leads-page .crm-metrics-strip__item--link{border-radius:var(--crm-radius-sm);transition:background .1s ease}
#crm-leads-page .crm-metrics-strip__item--link:hover{background:var(--crm-surface-sunken);color:var(--crm-text)}
#crm-leads-page .crm-metrics-strip__item--link.is-active{background:var(--crm-brand-soft);color:var(--crm-link, var(--crm-brand))}
#crm-leads-page .crm-metrics-strip__item--link.is-active strong{color:var(--crm-link, var(--crm-brand))}
#crm-leads-page .crm-metrics-strip__label{
    font-size:var(--crm-text-xs);font-weight:600;text-transform:uppercase;letter-spacing:.04em;color:var(--crm-text-muted);
}
#crm-leads-page .crm-metrics-strip__item strong{
    font-size:var(--crm-text-sm);font-weight:800;color:var(--crm-brand);font-variant-numeric:tabular-nums;
}
#crm-leads-page .crm-metrics-strip__sep{width:1px;height:16px;background:var(--crm-border);margin:0 2px}
#crm-leads-page .crm-metrics-strip__links{display:flex;align-items:center;gap:12px}
#crm-leads-page .crm-metrics-strip__link{
    font-size:var(--crm-text-sm);font-weight:500;color:var(--crm-link, var(--crm-brand));text-decoration:none;
}
#crm-leads-page .crm-metrics-strip__link:hover{text-decoration:underline;color:var(--crm-brand-hover)}

#crm-leads-page .crm-metrics-strip__hint{font-size:12px;color:var(--crm-text-muted);font-weight:500}
#crm-leads-page .crm-metrics-strip--links-only .crm-metrics-strip__items{min-height:0}
#crm-leads-page .crm-metrics-strip--links-only{padding:10px 18px}

/* Filter workspace / Lead finder */
#crm-leads-page .crm-filter-workspace{padding:14px 18px 12px;border-bottom:1px solid var(--crm-border);background:linear-gradient(180deg,var(--crm-surface),rgba(15,39,74,.02))}
#crm-leads-page .crm-lead-finder{display:grid;gap:12px}
#crm-leads-page .crm-lead-finder__lookup{display:grid;gap:10px;padding-bottom:12px;border-bottom:1px solid var(--crm-border)}
#crm-leads-page .crm-ai-search{position:relative;display:grid;gap:8px}
#crm-leads-page .crm-ai-search__head{display:flex;flex-wrap:wrap;align-items:center;gap:8px 12px}
#crm-leads-page .crm-ai-search__badge{
    display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;
    background:linear-gradient(135deg,rgba(15,39,74,.94),rgba(197,168,109,.82));color:#fff;
    font-size:11px;font-weight:700;letter-spacing:.03em;
}
#crm-leads-page .crm-ai-search__badge iconify-icon{font-size:14px}
#crm-leads-page .crm-ai-search__hint{font-size:12px;color:var(--crm-text-muted)}
#crm-leads-page .crm-ai-search__shell{
    padding:5px 5px 5px 10px;min-height:46px;
    border:1px solid rgba(197,168,109,.35);border-radius:14px;
    background:linear-gradient(135deg,rgba(255,255,255,.98),rgba(197,168,109,.06));
    box-shadow:0 10px 28px rgba(15,39,74,.07),inset 0 1px 0 rgba(255,255,255,.8);
}
#crm-leads-page .crm-ai-search__shell:focus-within{
    border-color:rgba(197,168,109,.75);box-shadow:0 12px 32px rgba(15,39,74,.1),0 0 0 3px rgba(197,168,109,.18);
}
#crm-leads-page .crm-ai-search__icon{
    display:grid;place-items:center;width:34px;height:34px;border-radius:10px;flex-shrink:0;
    background:linear-gradient(135deg,rgba(15,39,74,.08),rgba(197,168,109,.16));color:var(--crm-brand);
}
#crm-leads-page .crm-ai-search__icon iconify-icon{font-size:18px}
#crm-leads-page .crm-ai-search__input{font-size:14px}
#crm-leads-page .crm-ai-search__go{
    background:linear-gradient(135deg,rgba(15,39,74,.96),rgba(197,168,109,.78));
}
#crm-leads-page .crm-ai-search__go:hover{filter:brightness(1.05)}
#crm-leads-page .crm-ai-search__panel{
    border-color:rgba(197,168,109,.28);box-shadow:0 18px 44px rgba(15,39,74,.14);
}
#crm-leads-page .crm-ai-search__panel-kicker{
    display:flex;align-items:center;gap:8px;margin-bottom:10px;padding:8px 10px;border-radius:10px;
    background:linear-gradient(135deg,rgba(15,39,74,.05),rgba(197,168,109,.1));color:var(--crm-text-muted);font-size:11px;font-weight:600;
}
#crm-leads-page .crm-ai-search__panel-kicker iconify-icon{font-size:15px;color:var(--crm-brand);flex-shrink:0}
#crm-leads-page .crm-ai-search__interpretation{
    background:linear-gradient(135deg,rgba(22,163,74,.1),rgba(197,168,109,.08));border:1px solid rgba(22,163,74,.16);
}
#crm-leads-page .crm-ai-search__suggestion{
    border-color:rgba(197,168,109,.22);background:linear-gradient(180deg,var(--crm-surface),rgba(197,168,109,.04));
}
#crm-leads-page .crm-lead-finder__quick{display:grid;gap:0}
#crm-leads-page .crm-lead-finder__quick-pills{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
#crm-leads-page .crm-quick-pill{
    display:inline-flex;align-items:center;gap:6px;min-height:34px;padding:6px 14px;border:1px solid var(--crm-border);
    border-radius:999px;background:var(--crm-surface);color:var(--crm-text-muted);font-size:12px;font-weight:600;
    text-decoration:none;white-space:nowrap;transition:background .1s ease,border-color .1s ease,color .1s ease;
}
#crm-leads-page .crm-quick-pill:hover{background:var(--crm-brand-soft);border-color:rgba(15,39,74,.16);color:var(--crm-brand)}
#crm-leads-page .crm-quick-pill.is-active{background:var(--crm-brand);border-color:var(--crm-brand);color:#fff}
#crm-leads-page .crm-quick-pill iconify-icon{font-size:15px;flex-shrink:0}
#crm-leads-page .crm-lead-finder__sources{display:grid;gap:10px}
#crm-leads-page .crm-lead-finder__sources-head{display:grid;gap:2px}
#crm-leads-page .crm-lead-finder__sources-title{margin:0;font-size:14px;font-weight:700;color:var(--crm-text);letter-spacing:-.01em}
#crm-leads-page .crm-lead-finder__sources-sub{margin:0;font-size:12px;color:var(--crm-text-muted)}
#crm-leads-page .crm-lead-finder__source-grid{
    display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:8px;
}
#crm-leads-page .crm-source-card{
    display:grid;justify-items:center;gap:6px;padding:12px 8px;border:2px solid var(--crm-border);border-radius:14px;
    background:var(--crm-surface);color:var(--crm-text-muted);text-decoration:none;text-align:center;
    transition:border-color .12s ease,background .12s ease,box-shadow .12s ease,transform .12s ease;
}
#crm-leads-page .crm-source-card:hover{border-color:rgba(15,39,74,.22);background:var(--crm-brand-soft);transform:translateY(-1px)}
#crm-leads-page .crm-source-card.is-active{
    border-color:var(--crm-brand);background:linear-gradient(180deg,rgba(15,39,74,.06),rgba(197,168,109,.1));
    box-shadow:0 8px 22px rgba(15,39,74,.1);color:var(--crm-brand);
}
#crm-leads-page .crm-source-card.is-empty:not(.is-active){opacity:.72}
#crm-leads-page .crm-source-card__icon{
    display:grid;place-items:center;width:36px;height:36px;border-radius:12px;background:var(--crm-surface-sunken);
}
#crm-leads-page .crm-source-card__icon iconify-icon{font-size:20px}
#crm-leads-page .crm-source-card.is-active .crm-source-card__icon{background:var(--crm-brand);color:#fff}
#crm-leads-page .crm-source-card--facebook .crm-source-card__icon{background:rgba(37,99,235,.1);color:#1d4ed8}
#crm-leads-page .crm-source-card--facebook.is-active .crm-source-card__icon{background:#1877f2;color:#fff}
#crm-leads-page .crm-source-card--tiktok .crm-source-card__icon{background:rgba(15,23,42,.08);color:#0f172a}
#crm-leads-page .crm-source-card--tiktok.is-active .crm-source-card__icon{background:#0f172a;color:#fff}
#crm-leads-page .crm-source-card--forms .crm-source-card__icon{background:rgba(8,145,178,.12);color:#0e7490}
#crm-leads-page .crm-source-card--forms.is-active .crm-source-card__icon{background:#0891b2;color:#fff}
#crm-leads-page .crm-source-card--import .crm-source-card__icon{background:rgba(197,168,109,.16);color:#9a7b42}
#crm-leads-page .crm-source-card--import.is-active .crm-source-card__icon{background:linear-gradient(135deg,#0f274a,#c5a86d);color:#fff}
#crm-leads-page .crm-source-card__label{font-size:12px;font-weight:700;line-height:1.2}
#crm-leads-page .crm-source-card__count{font-size:16px;font-weight:800;font-variant-numeric:tabular-nums;color:var(--crm-text);line-height:1}
#crm-leads-page .crm-source-card.is-active .crm-source-card__count{color:var(--crm-brand)}
#crm-leads-page .crm-lead-finder__step2{
    display:grid;gap:10px;padding:12px 14px;border:1px solid rgba(15,39,74,.12);border-radius:14px;
    background:linear-gradient(135deg,rgba(15,39,74,.03),rgba(197,168,109,.07));
}
#crm-leads-page .crm-lead-finder__step2-head{display:flex;align-items:flex-start;gap:10px;color:var(--crm-text-muted);font-size:12px}
#crm-leads-page .crm-lead-finder__step2-head iconify-icon{font-size:16px;color:var(--crm-brand);margin-top:2px;flex-shrink:0}
#crm-leads-page .crm-lead-finder__step2-head strong{display:block;color:var(--crm-text);font-size:13px;margin-bottom:2px}
#crm-leads-page .crm-lead-finder__step2-options{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
#crm-leads-page .crm-lead-finder__step2-empty{font-size:12px;color:var(--crm-text-muted);font-style:italic}
#crm-leads-page .crm-source-pill{
    display:inline-flex;align-items:center;gap:6px;min-height:36px;padding:6px 12px;border:1px solid var(--crm-border);
    border-radius:999px;background:var(--crm-surface);color:var(--crm-text-muted);font-size:12px;font-weight:600;
    text-decoration:none;white-space:nowrap;transition:background .1s ease,border-color .1s ease,color .1s ease;
}
#crm-leads-page .crm-source-pill:hover{background:var(--crm-brand-soft);border-color:rgba(15,39,74,.16);color:var(--crm-brand)}
#crm-leads-page .crm-source-pill.is-active{background:var(--crm-brand);border-color:var(--crm-brand);color:#fff}
#crm-leads-page .crm-source-pill.is-empty:not(.is-active){opacity:.65}
#crm-leads-page .crm-source-pill iconify-icon{font-size:15px;flex-shrink:0}
#crm-leads-page .crm-source-pill__count{
    min-width:18px;height:18px;padding:0 6px;border-radius:999px;background:var(--crm-surface-sunken);
    color:var(--crm-text-muted);font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;
}
#crm-leads-page .crm-source-pill.is-active .crm-source-pill__count{background:rgba(255,255,255,.18);color:#fff}
#crm-leads-page .crm-lead-finder__refine-form{display:grid;gap:8px}
#crm-leads-page .crm-lead-finder__more-row{position:relative}
#crm-leads-page .crm-lead-finder__customize{
    position:absolute;top:0;right:0;display:inline-flex;align-items:center;gap:6px;
    padding:4px 8px;border-radius:7px;font-size:12.5px;font-weight:600;color:var(--crm-text-muted,#697386);text-decoration:none;
}
#crm-leads-page .crm-lead-finder__customize:hover{background:var(--crm-brand-soft,rgba(15,39,74,.08));color:var(--crm-brand,#0f274a)}
html[data-theme="dark"] #crm-leads-page .crm-lead-finder__customize:hover{color:#8dbdff}
#crm-leads-page .crm-lead-finder__more-row:not(:has(details)){min-height:28px}
#crm-leads-page .crm-lead-finder__more{border:0;padding:0;background:transparent}
#crm-leads-page .crm-lead-finder__more[open]{padding-bottom:4px}
#crm-leads-page .crm-lead-finder__more-chevron{font-size:13px;transition:transform .15s ease}
#crm-leads-page .crm-lead-finder__more[open] .crm-lead-finder__more-chevron{transform:rotate(180deg)}
#crm-leads-page .crm-lead-finder__more-summary{
    display:inline-flex;align-items:center;gap:6px;padding:6px 0;cursor:pointer;list-style:none;
    font-size:12px;font-weight:600;color:var(--crm-text-muted);
}
#crm-leads-page .crm-lead-finder__more-summary::-webkit-details-marker{display:none}
#crm-leads-page .crm-lead-finder__more[open] .crm-lead-finder__more-summary{color:var(--crm-text)}
#crm-leads-page .crm-lead-finder__refine{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:10px 12px;
}
#crm-leads-page .crm-lead-finder__refine-field label{
    display:block;margin-bottom:4px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--crm-text-muted);
}
#crm-leads-page .crm-lead-finder__refine-field .form-select,
#crm-leads-page .crm-lead-finder__refine-field .form-control{
    height:34px;padding:4px 10px;border:1px solid var(--crm-border);border-radius:10px;
    font-size:12px;color:var(--crm-text);background:var(--crm-surface);box-shadow:none;
}
#crm-leads-page .crm-lead-finder__refine-field .form-select:focus,
#crm-leads-page .crm-lead-finder__refine-field .form-control:focus{
    border-color:var(--crm-link, var(--crm-brand));box-shadow:0 0 0 3px rgba(197,168,109,.14);
}
#crm-leads-page .crm-lead-finder__refine-field--wide{grid-column:1 / -1}
#crm-leads-page .crm-lead-finder__campaign-row{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
#crm-leads-page .crm-lead-finder__campaign-row .form-control{flex:1 1 220px;min-width:0}
#crm-leads-page .crm-lead-finder__refine-field .form-select{
    padding-right:30px;cursor:pointer;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12' fill='none' stroke='%23697386' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M2.5 4.5 6 8l3.5-3.5'/%3E%3C/svg%3E")!important;
    background-repeat:no-repeat!important;background-position:right 11px center!important;background-size:12px 12px!important;
}
html[data-theme="dark"] #crm-leads-page .crm-lead-finder__refine-field .form-select{
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12' fill='none' stroke='%23aab6c8' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M2.5 4.5 6 8l3.5-3.5'/%3E%3C/svg%3E")!important;
}

/* Date range filter */
#crm-leads-page .crm-date-filter{position:relative}
#crm-leads-page .crm-date-filter__trigger{cursor:pointer;font-family:inherit}
#crm-leads-page .crm-date-filter__chevron{font-size:12px}
#crm-leads-page .crm-date-filter__panel{
    position:absolute;z-index:1050;top:calc(100% + 6px);left:0;width:max-content;max-width:calc(100vw - 24px);
    border:1px solid var(--crm-border);border-radius:12px;background:var(--crm-surface);
    box-shadow:0 14px 36px rgba(15,39,74,.18);overflow:hidden;
}
#crm-leads-page .crm-date-filter__panel[hidden]{display:none}
#crm-leads-page .crm-date-filter__panel.is-right{left:auto;right:0}
#crm-leads-page .crm-date-filter__fields{display:flex;gap:4px;padding:8px 10px;border-bottom:1px solid var(--crm-border);overflow-x:auto}
#crm-leads-page .crm-date-filter__field{
    flex:0 0 auto;padding:5px 10px;border:0;border-radius:7px;background:transparent;color:var(--crm-text-muted);font-size:12px;font-weight:600;cursor:pointer;
}
#crm-leads-page .crm-date-filter__field:hover{background:var(--crm-brand-soft);color:var(--crm-text)}
#crm-leads-page .crm-date-filter__field.is-active{background:var(--crm-brand);color:#fff}
#crm-leads-page .crm-date-filter__body{display:flex}
#crm-leads-page .crm-date-filter__presets{
    display:flex;flex-direction:column;gap:2px;width:128px;flex:0 0 auto;padding:10px 8px;border-right:1px solid var(--crm-border);
}
#crm-leads-page .crm-date-filter__preset{
    padding:7px 9px;border:0;border-radius:7px;background:transparent;color:var(--crm-text);font-size:12.5px;font-weight:500;text-align:left;white-space:nowrap;cursor:pointer;
}
#crm-leads-page .crm-date-filter__preset:hover{background:var(--crm-brand-soft)}
#crm-leads-page .crm-date-filter__preset.is-active{background:var(--crm-brand-soft);font-weight:700}
#crm-leads-page .crm-date-filter__calendar{position:relative;padding:12px 14px}
#crm-leads-page .crm-date-filter__nav{
    position:absolute;top:10px;display:grid;place-items:center;width:28px;height:28px;border:0;border-radius:7px;background:transparent;color:var(--crm-text-muted);cursor:pointer;
}
#crm-leads-page .crm-date-filter__nav:hover{background:var(--crm-brand-soft);color:var(--crm-text)}
#crm-leads-page .crm-date-filter__nav--prev{left:12px}
#crm-leads-page .crm-date-filter__nav--next{right:12px}
#crm-leads-page .crm-date-filter__months{display:flex;gap:20px}
#crm-leads-page .crm-date-filter__month-title{margin-bottom:8px;font-size:13px;font-weight:700;line-height:24px;text-align:center;color:var(--crm-text)}
#crm-leads-page .crm-date-filter__grid{display:grid;grid-template-columns:repeat(7,34px);row-gap:2px}
#crm-leads-page .crm-date-filter__weekday{height:24px;font-size:11px;font-weight:600;line-height:24px;text-align:center;color:var(--crm-text-muted)}
#crm-leads-page .crm-date-filter__day{
    height:34px;padding:0;border:0;border-radius:7px;background:transparent;color:var(--crm-text);font-size:12.5px;cursor:pointer;
}
#crm-leads-page .crm-date-filter__day:hover{background:var(--crm-brand-soft)}
#crm-leads-page .crm-date-filter__day.is-today{font-weight:700;box-shadow:inset 0 0 0 1px var(--crm-border-strong)}
#crm-leads-page .crm-date-filter__day.is-between{border-radius:0;background:var(--crm-brand-soft)}
#crm-leads-page .crm-date-filter__day.is-edge{background:var(--crm-brand);color:#fff;font-weight:700}
#crm-leads-page .crm-date-filter__footer{display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px;padding:10px 14px;border-top:1px solid var(--crm-border)}
#crm-leads-page .crm-date-filter__input{display:grid;gap:3px;margin:0;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--crm-text-muted)}
#crm-leads-page .crm-date-filter__input .form-control{width:144px;min-height:34px;height:34px;padding:0 8px;font-size:12.5px}
#crm-leads-page .crm-date-filter__actions{display:flex;gap:6px;margin-left:auto}
#crm-leads-page .crm-date-filter__actions button:disabled{opacity:.5;cursor:not-allowed}
html[data-theme="dark"] #crm-leads-page .crm-date-filter__field.is-active,
html[data-theme="dark"] #crm-leads-page .crm-date-filter__day.is-edge{background:#30496a}
html[data-theme="dark"] #crm-leads-page .crm-date-filter__input .form-control{color-scheme:dark}
@media(max-width:820px){
    #crm-leads-page .crm-date-filter{position:static}
    #crm-leads-page .crm-lead-finder__quick{position:relative}
    #crm-leads-page .crm-date-filter__panel{left:0;right:0}
    #crm-leads-page .crm-date-filter__panel{width:auto;max-width:none}
    #crm-leads-page .crm-date-filter__body{flex-direction:column}
    #crm-leads-page .crm-date-filter__presets{flex-direction:row;flex-wrap:wrap;width:auto;border-right:0;border-bottom:1px solid var(--crm-border)}
    #crm-leads-page .crm-date-filter__preset{background:var(--crm-surface-sunken)}
    #crm-leads-page .crm-date-filter__month:nth-child(2){display:none}
    #crm-leads-page .crm-date-filter__grid{grid-template-columns:repeat(7,minmax(0,1fr))}
    #crm-leads-page .crm-date-filter__months{display:block}
    #crm-leads-page .crm-date-filter__input{flex:1 1 120px}
    #crm-leads-page .crm-date-filter__input .form-control{width:100%}
}

/* No results */
#crm-leads-page.is-no-results .crm-workflow-board,
#crm-leads-page.is-no-results .crm-leads-list-shell{display:none!important}
#crm-leads-page .crm-leads-no-results{
    display:flex;flex-direction:column;align-items:center;gap:8px;margin:0 0 16px;padding:44px 20px;
    border:1px solid var(--crm-border);border-radius:12px;background:var(--crm-surface);text-align:center;
}
#crm-leads-page .crm-leads-no-results__icon{
    display:grid;place-items:center;width:48px;height:48px;border-radius:12px;background:var(--crm-brand-soft);color:var(--crm-brand);font-size:24px;
}
html[data-theme="dark"] #crm-leads-page .crm-leads-no-results__icon{color:#8dbdff}
#crm-leads-page .crm-leads-no-results h3{margin:4px 0 0;font-size:16px;font-weight:700;color:var(--crm-text)}
#crm-leads-page .crm-leads-no-results p{max-width:460px;margin:0;font-size:13px;color:var(--crm-text-muted)}
#crm-leads-page .crm-leads-no-results__actions{display:flex;flex-wrap:wrap;justify-content:center;gap:8px;margin-top:8px}

#crm-leads-page .crm-lead-finder__active{
    display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:10px 12px;border-radius:12px;
    background:linear-gradient(135deg,rgba(15,39,74,.04),rgba(197,168,109,.08));border:1px solid var(--crm-border);
}
#crm-leads-page .crm-lead-finder__active--source-only{gap:10px}
#crm-leads-page .crm-lead-finder__active-label{
    font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--crm-text-muted);flex-shrink:0;
}
#crm-leads-page .crm-lead-finder__active-list{display:flex;flex-wrap:wrap;align-items:center;gap:6px;min-width:0;flex:1}
#crm-leads-page .crm-lead-finder__clear{
    margin-left:auto;flex-shrink:0;font-size:11px;font-weight:600;color:var(--crm-link, var(--crm-brand));text-decoration:none;
}
#crm-leads-page .crm-lead-finder__clear:hover{text-decoration:underline}
#crm-leads-page .crm-smart-search{position:relative;margin-bottom:0}
#crm-leads-page .crm-smart-search__shell{
    display:flex;align-items:center;gap:10px;min-height:46px;padding:6px 8px 6px 12px;
    border:1px solid rgba(15,39,74,.14);border-radius:14px;background:var(--crm-surface);
    box-shadow:0 8px 24px rgba(15,39,74,.06);transition:border-color .15s ease,box-shadow .15s ease;
}
#crm-leads-page .crm-smart-search__shell:focus-within{
    border-color:rgba(197,168,109,.65);box-shadow:0 10px 28px rgba(15,39,74,.08),0 0 0 3px rgba(197,168,109,.16);
}
#crm-leads-page .crm-smart-search__badge{
    display:inline-flex;align-items:center;gap:5px;flex-shrink:0;padding:4px 8px;border-radius:999px;
    background:linear-gradient(135deg,rgba(15,39,74,.92),rgba(197,168,109,.82));color:#fff;
    font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;
}
#crm-leads-page .crm-smart-search__badge iconify-icon{font-size:13px}
#crm-leads-page .crm-smart-search__input{
    flex:1;border:0;background:transparent;min-width:0;padding:8px 0;font-size:14px;color:var(--crm-text);outline:none;
}
#crm-leads-page .crm-smart-search__input::placeholder{color:var(--crm-text-muted)}
#crm-leads-page .crm-smart-search__go{
    display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:34px;padding:0 14px;border:0;border-radius:10px;
    background:var(--crm-brand);color:#fff;font-size:12px;font-weight:600;cursor:pointer;flex-shrink:0;
}
#crm-leads-page .crm-smart-search__go iconify-icon{font-size:16px}
#crm-leads-page .crm-smart-search__go span,
#crm-leads-page .crm-ai-search__go span{display:inline}
#crm-leads-page .crm-smart-search__go:hover{background:var(--crm-brand-hover)}
#crm-leads-page .crm-smart-search__panel{
    position:absolute;left:0;right:0;top:calc(100% + 8px);z-index:30;padding:12px;
    border:1px solid var(--crm-border);border-radius:14px;background:var(--crm-surface);
    box-shadow:0 16px 40px rgba(15,39,74,.12);
}
#crm-leads-page .crm-smart-search__interpretation{
    display:flex;align-items:center;gap:8px;margin-bottom:10px;padding:8px 10px;border-radius:10px;
    background:rgba(22,163,74,.08);color:#15803d;font-size:12px;font-weight:600;
}
#crm-leads-page .crm-smart-search__section-label{
    display:block;margin-bottom:8px;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--crm-text-muted);
}
#crm-leads-page .crm-smart-search__suggestions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
#crm-leads-page .crm-smart-search__suggestion{
    display:flex;flex-direction:column;align-items:flex-start;gap:2px;padding:10px 12px;border:1px solid var(--crm-border);
    border-radius:12px;background:var(--crm-surface-sunken);text-align:left;cursor:pointer;transition:background .1s ease,border-color .1s ease;
}
#crm-leads-page .crm-smart-search__suggestion:hover{background:var(--crm-brand-soft);border-color:rgba(15,39,74,.16)}
#crm-leads-page .crm-smart-search__suggestion strong{font-size:12px;color:var(--crm-text)}
#crm-leads-page .crm-smart-search__suggestion span{font-size:11px;color:var(--crm-text-muted)}

#crm-leads-page .crm-smart-views{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
#crm-leads-page .crm-smart-view{
    display:inline-flex;align-items:center;gap:6px;min-height:34px;padding:6px 12px;border:1px solid var(--crm-border);
    border-radius:999px;background:var(--crm-surface);color:var(--crm-text-muted);font-size:12px;font-weight:600;
    text-decoration:none;cursor:pointer;transition:background .1s ease,border-color .1s ease,color .1s ease;
}
#crm-leads-page .crm-smart-view:hover{background:var(--crm-brand-soft);border-color:rgba(15,39,74,.16);color:var(--crm-brand)}
#crm-leads-page .crm-smart-view.is-active{background:var(--crm-brand);border-color:var(--crm-brand);color:#fff}
#crm-leads-page .crm-smart-view--more{margin-left:auto}
#crm-leads-page .crm-smart-view--clear{border-style:dashed;color:var(--crm-text-muted);background:transparent}
#crm-leads-page .crm-smart-view__count{
    min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:var(--crm-brand);color:#fff;
    font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;
}
#crm-leads-page .crm-smart-view.is-active .crm-smart-view__count{background:rgba(255,255,255,.18)}

#crm-leads-page .crm-filter-chip{
    display:inline-flex;align-items:center;gap:6px;min-height:32px;padding:5px 11px;border:1px solid var(--crm-border);
    border-radius:999px;background:var(--crm-surface);color:var(--crm-text-muted);font-size:12px;font-weight:600;
    text-decoration:none;white-space:nowrap;transition:background .1s ease,border-color .1s ease,color .1s ease;
}
#crm-leads-page .crm-filter-chip:hover{background:var(--crm-brand-soft);border-color:rgba(15,39,74,.16);color:var(--crm-brand)}
#crm-leads-page .crm-filter-chip.is-active{background:var(--crm-brand);border-color:var(--crm-brand);color:#fff}
#crm-leads-page .crm-filter-chip iconify-icon{font-size:15px;flex-shrink:0}
#crm-leads-page .crm-filter-chip__count{
    min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:var(--crm-surface-sunken);
    color:var(--crm-text-muted);font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;
}
#crm-leads-page .crm-filter-chip.is-active .crm-filter-chip__count{background:rgba(255,255,255,.18);color:#fff}
#crm-leads-page .crm-filter-workspace__chevron{font-size:14px;transition:transform .15s ease}
#crm-leads-page .crm-filter-workspace__filter-count{
    min-width:18px;height:18px;padding:0 5px;border-radius:999px;background:var(--crm-brand);color:#fff;
    font-size:10px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;
}

#crm-leads-page .crm-filter-workspace__btn{
    display:inline-flex;align-items:center;justify-content:center;min-height:32px;padding:4px 12px;
    border-radius:var(--crm-radius-sm);font-size:var(--crm-text-sm);font-weight:500;text-decoration:none;
    border:1px solid transparent;cursor:pointer;transition:background .1s ease,border-color .1s ease;
}
#crm-leads-page .crm-filter-workspace__btn--primary{background:var(--crm-link, var(--crm-brand));border-color:var(--crm-link, var(--crm-brand));color:#fff}
#crm-leads-page .crm-filter-workspace__btn--primary:hover{background:var(--crm-brand-hover);border-color:var(--crm-brand-hover);color:#fff}
#crm-leads-page .crm-filter-workspace__btn--ghost{background:transparent;border-color:var(--crm-border-strong);color:var(--crm-text-muted)}
#crm-leads-page .crm-filter-workspace__btn--ghost:hover{background:var(--crm-surface-sunken);color:var(--crm-text)}

#crm-leads-page .crm-filter-workspace__active{
    display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:10px;padding-top:10px;border-top:1px dashed var(--crm-border);
}
#crm-leads-page .crm-filter-workspace__active-label{
    font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--crm-text-muted);
}
#crm-leads-page .crm-filter-workspace__active-list{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
#crm-leads-page .crm-filter-workspace__context{margin-top:8px;font-size:12px;color:var(--crm-text-muted)}
#crm-leads-page .crm-active-filter{
    display:inline-flex;align-items:center;gap:5px;max-width:100%;
    padding:4px 8px 4px 10px;border:1px solid rgba(15,39,74,.14);border-radius:999px;
    background:linear-gradient(135deg,rgba(15,39,74,.05),rgba(197,168,109,.08));
    color:var(--crm-brand);font-size:11px;font-weight:600;text-decoration:none;
}
#crm-leads-page .crm-active-filter:hover{background:var(--crm-brand-soft);border-color:rgba(15,39,74,.2)}
#crm-leads-page .crm-active-filter__label{color:var(--crm-text-muted);font-weight:700;text-transform:uppercase;letter-spacing:.03em;font-size:10px}
#crm-leads-page .crm-active-filter__value{color:var(--crm-text);font-weight:600}
#crm-leads-page .crm-active-filter iconify-icon{font-size:14px;color:var(--crm-text-muted);flex-shrink:0}

#crm-leads-page .crm-filter-workspace__advanced{
    margin-top:12px;padding-top:12px;border-top:1px solid var(--crm-border);
}
#crm-leads-page .crm-filter-workspace__advanced-grid{
    display:grid;grid-template-columns:repeat(4,minmax(140px,1fr));gap:10px 12px;margin-bottom:10px;
}
#crm-leads-page .crm-filter-workspace__field label{
    display:block;margin-bottom:4px;font-size:var(--crm-text-xs);font-weight:600;
    color:var(--crm-text-muted);text-transform:uppercase;letter-spacing:.04em;
}
#crm-leads-page .crm-filter-workspace__field .form-control,
#crm-leads-page .crm-filter-workspace__field .form-select{
    height:32px;padding:4px 8px;border:2px solid var(--crm-border);border-radius:var(--crm-radius-sm);
    font-size:var(--crm-text-sm);color:var(--crm-text);box-shadow:none;
}
#crm-leads-page .crm-filter-workspace__field .form-control:focus,
#crm-leads-page .crm-filter-workspace__field .form-select:focus{
    border-color:var(--crm-link, var(--crm-brand));box-shadow:none;
}
#crm-leads-page .crm-filter-workspace__advanced-actions{display:flex;align-items:center;gap:8px}

/* Toolbar */
#crm-leads-page .crm-leads-toolbar{
    display:flex;align-items:center;justify-content:space-between;gap:12px;
    margin:0;padding:10px 16px;border-bottom:1px solid var(--crm-border);background:var(--crm-surface-sunken);
}
#crm-leads-page .crm-leads-toolbar__left{display:flex;flex-wrap:wrap;align-items:center;gap:12px;min-width:0}
#crm-leads-page .crm-leads-toolbar__right{display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:6px}
#crm-leads-page .crm-leads-toolbar__meta{display:flex;flex-wrap:wrap;align-items:center;gap:8px;color:var(--crm-text-muted);font-size:var(--crm-text-sm)}
#crm-leads-page .crm-leads-toolbar__meta strong{color:var(--crm-text);font-weight:600;font-variant-numeric:tabular-nums}
#crm-leads-page .crm-leads-toolbar__filters{
    padding:1px 6px;border-radius:var(--crm-radius-sm);background:var(--crm-surface-sunken);
    font-size:var(--crm-text-xs);font-weight:600;color:var(--crm-text-muted);
}
#crm-leads-page .crm-leads-toolbar__saved{display:flex;flex-wrap:wrap;align-items:center;gap:4px}
#crm-leads-page .crm-view-toggle{
    padding:3px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-md);background:var(--crm-surface);box-shadow:var(--crm-shadow-sm);
}
#crm-leads-page .crm-view-toggle button{
    min-width:72px;height:32px;padding:0 12px;border-radius:var(--crm-radius-sm);background:transparent;
    display:inline-flex;align-items:center;justify-content:center;gap:5px;
    font-size:var(--crm-text-xs);font-weight:600;color:var(--crm-text-muted);
}
#crm-leads-page .crm-view-toggle button[data-view="board"]::after{content:"Board"}
#crm-leads-page .crm-view-toggle button[data-view="list"]::after{content:"List"}
#crm-leads-page .crm-view-toggle button.is-active[data-view="board"]{background:var(--crm-brand);color:#fff}
#crm-leads-page .crm-view-toggle button.is-active[data-view="list"]{background:var(--crm-accent-soft);color:var(--crm-brand)}
#crm-leads-page .crm-leads-toolbar .btn{
    min-height:28px;padding:2px 10px!important;border-radius:var(--crm-radius-sm)!important;
    font-size:var(--crm-text-xs)!important;font-weight:500!important;
}
#crm-leads-page .crm-saved-filter-chip{
    display:inline-flex;align-items:center;border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);
    background:var(--crm-surface);overflow:hidden;
}
#crm-leads-page .crm-saved-filter-chip__link{
    padding:2px 8px;font-size:var(--crm-text-xs);font-weight:500;color:var(--crm-link, var(--crm-brand));text-decoration:none;
}
#crm-leads-page .crm-saved-filter-chip__link:hover{text-decoration:underline}
#crm-leads-page .crm-saved-filter-chip__remove{
    padding:2px 6px;border:0;border-left:1px solid var(--crm-border);background:transparent;color:var(--crm-text-muted);cursor:pointer;
}
#crm-leads-page .crm-save-filter-inline{margin:0 16px 12px;padding:10px 12px;border:1px dashed var(--crm-border);border-radius:var(--crm-radius-sm);background:var(--crm-surface-sunken)}
#crm-leads-page .crm-save-filter-inline__inner{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
#crm-leads-page .crm-save-filter-inline .form-control{max-width:240px;height:32px;font-size:var(--crm-text-sm)}

#crm-leads-page .crm-inline-trigger{min-width:96px;max-width:160px}
#crm-leads-page .crm-inline-control--owner .crm-inline-trigger{min-width:112px}
#crm-leads-page .crm-inline-menu{
    padding:6px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-md);
    box-shadow:var(--crm-shadow-md);background:var(--crm-surface);
}

/* Board */
#crm-leads-page .crm-workflow-board{
    display:grid;grid-auto-flow:column;grid-auto-columns:340px;gap:12px;
    overflow-x:auto;padding:14px 16px 16px;scroll-snap-type:x proximity;
    scrollbar-width:thin;scrollbar-color:var(--crm-border-strong) transparent;
    background:var(--crm-surface-sunken);
}
#crm-leads-page.is-dragging-column .crm-workflow-board,
#crm-leads-page.is-dragging-board-card .crm-workflow-board{
    scroll-snap-type:none;
}
#crm-leads-page .crm-board-column{
    scroll-snap-align:start;display:flex;flex-direction:column;
    min-height:460px;max-height:calc(100vh - 240px);
    border:1px solid var(--crm-border);border-radius:var(--crm-radius-md);background:var(--crm-surface);overflow:hidden;
    box-shadow:var(--crm-shadow-sm);
}
#crm-leads-page .crm-board-column__head{
    display:flex;align-items:center;justify-content:space-between;gap:8px;
    padding:10px 12px;border-bottom:1px solid var(--crm-border);background:var(--crm-surface);flex:0 0 auto;
}
#crm-leads-page .crm-board-column__head[data-crm-column-handle]{cursor:grab;user-select:none;touch-action:none}
#crm-leads-page .crm-board-column__head[data-crm-column-handle]:active{cursor:grabbing}
#crm-leads-page .crm-board-column__grip{
    display:grid;place-items:center;width:18px;height:18px;flex:0 0 18px;
    color:var(--crm-text-muted);opacity:.7;
}
#crm-leads-page .crm-board-column__grip iconify-icon{font-size:16px}
#crm-leads-page .crm-board-column.is-column-dragging{
    position:relative;z-index:4;
    border-color:var(--crm-link, var(--crm-brand));
    box-shadow:0 16px 36px rgba(15,39,74,.18);
    transition:none;
    pointer-events:none;
}
#crm-leads-page .crm-board-column.is-column-drop-target{
    border-color:var(--crm-link, var(--crm-brand));
    box-shadow:inset 0 0 0 2px var(--crm-brand-glow, rgba(76,154,255,.35));
}
#crm-leads-page.is-dragging-column,
#crm-leads-page.is-dragging-column .crm-board-column__head[data-crm-column-handle]{cursor:grabbing}
#crm-leads-page.is-dragging-column .crm-board-column__body{pointer-events:none}
#crm-leads-page.is-dragging-column .crm-board-card{pointer-events:none}
body.crm-column-dragging{user-select:none;cursor:grabbing}
#crm-leads-page .crm-board-column__title-wrap{display:flex;align-items:center;gap:8px;min-width:0}
#crm-leads-page .crm-board-column__dot{
    width:8px;height:8px;border-radius:50%;flex:0 0 8px;background:var(--crm-border-strong);
}
#crm-leads-page .crm-board-column[data-status="new"] .crm-board-column__dot{background:#8B5CF6}
#crm-leads-page .crm-board-column[data-status="pending"] .crm-board-column__dot{background:#D97706}
#crm-leads-page .crm-board-column[data-status="enrolled"] .crm-board-column__dot{background:#16A34A}
#crm-leads-page .crm-board-column[data-status="not_interested"] .crm-board-column__dot{background:#DC2626}
#crm-leads-page .crm-board-column[data-status="spam"] .crm-board-column__dot{background:#64748B}
#crm-leads-page .crm-board-column__kicker{
    display:block;font-size:11px;font-weight:600;letter-spacing:.04em;
    text-transform:uppercase;color:var(--crm-text-muted);line-height:1.2;
}
#crm-leads-page .crm-board-column__head strong{display:block;font-size:18px;font-weight:600;color:var(--crm-text);line-height:1.2;font-variant-numeric:tabular-nums}
#crm-leads-page .crm-board-column__count{
    min-width:22px;height:20px;padding:0 6px;border-radius:var(--crm-radius-sm);
    display:grid;place-items:center;background:var(--crm-surface-sunken);
    color:var(--crm-text-muted);font-size:10px;font-weight:600;font-variant-numeric:tabular-nums;
}
#crm-leads-page .crm-board-column__body{
    display:flex;flex:1 1 auto;flex-direction:column;align-items:stretch;gap:8px;min-height:0;padding:8px;
    overflow-y:auto;overflow-x:hidden;scrollbar-width:thin;
}
#crm-leads-page .crm-board-column.is-drag-over{border-color:var(--crm-link, var(--crm-brand));box-shadow:0 0 0 2px var(--crm-brand-glow)}
#crm-leads-page .crm-board-column__body{padding:12px;gap:12px}
#crm-leads-page .crm-board-card{
    position:relative;display:flex;flex:0 0 auto;width:100%;min-height:228px;overflow:hidden;
    border:1px solid var(--crm-border);border-radius:12px;
    background:linear-gradient(180deg,var(--crm-surface) 0%,rgba(248,250,252,.92) 100%);
    box-shadow:0 1px 2px rgba(15,39,74,.05),0 4px 14px rgba(15,39,74,.04);
    cursor:pointer;
    transition:background var(--crm-duration) var(--crm-ease),border-color var(--crm-duration) var(--crm-ease),box-shadow var(--crm-duration) var(--crm-ease),transform var(--crm-duration) var(--crm-ease);
}
#crm-leads-page .crm-board-card__priority-rail{
    width:5px;flex:0 0 5px;align-self:stretch;
}
#crm-leads-page .crm-board-card__main{
    flex:1 1 auto;min-width:0;min-height:0;padding:14px 15px 13px 13px;
    display:flex;flex-direction:column;gap:0;
}
#crm-leads-page .crm-board-card:hover,#crm-leads-page .crm-board-card:focus-visible{
    background:var(--crm-surface);border-color:rgba(15,39,74,.2);
    box-shadow:0 8px 24px rgba(15,39,74,.1);transform:translateY(-2px);outline:none;
}
#crm-leads-page .crm-board-card:hover .crm-board-card__quick-action{opacity:1;pointer-events:auto}
#crm-leads-page .crm-board-card.is-dragging{opacity:.62;cursor:grabbing;box-shadow:0 4px 12px rgba(15,39,74,.12)}
#crm-leads-page .crm-board-card.is-reorder-over{outline:2px solid rgba(15,39,74,.28);outline-offset:2px}
#crm-leads-page .crm-board-card[draggable="true"]{cursor:grab}
#crm-leads-page .crm-leads-pagination__summary-note{font-size:12px;color:var(--crm-text-muted);margin-left:4px}
#crm-leads-page .crm-board-column__load-more{
    flex:0 0 auto;display:grid;place-items:center;min-height:36px;padding:8px 10px;
    border-radius:10px;border:1px dashed var(--crm-border);background:rgba(15,39,74,.02);
    color:var(--crm-text-muted);font-size:11px;font-weight:600;
}
#crm-leads-page .crm-board-column__body.is-loading-more .crm-board-column__load-more{
    border-color:rgba(15,39,74,.18);color:var(--crm-brand);
}
#crm-leads-page .crm-board-card__header{
    display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:12px;
}
#crm-leads-page .crm-board-card__ref{
    display:flex;flex-wrap:wrap;align-items:center;gap:6px;min-width:0;flex:1;
}
#crm-leads-page .crm-board-card__lead-id{
    font-size:10px;font-weight:700;color:var(--crm-text-muted);letter-spacing:.05em;text-transform:uppercase;
}
#crm-leads-page .crm-board-card__category-pill{margin:0;font-size:10px;padding:3px 8px}
#crm-leads-page .crm-board-card__flags{display:flex;align-items:center;gap:5px;flex-shrink:0}
#crm-leads-page .crm-board-card__quick-action{
    width:28px;height:28px;padding:0;border:1px solid var(--crm-border);border-radius:8px;
    background:var(--crm-surface);color:var(--crm-text-muted);display:grid;place-items:center;
    opacity:0;pointer-events:none;transition:opacity .15s ease,background .15s ease,color .15s ease,border-color .15s ease;
}
    #crm-leads-page .crm-board-card__quick-action:hover{background:var(--crm-brand-soft);color:var(--crm-brand);border-color:rgba(15,39,74,.15)}
    #crm-leads-page .crm-board-card__quick-action.is-danger:hover{background:#fef2f2;color:#b91c1c;border-color:#fecaca}
    #crm-leads-page .crm-lead-removing{opacity:0;transform:scale(.98);transition:.18s ease}
#crm-leads-page .crm-board-card__identity{
    display:flex;align-items:flex-start;gap:10px;margin-bottom:10px;
}
#crm-leads-page .crm-lead-avatar--board{
    width:36px;height:36px;flex:0 0 36px;font-size:12px;
    border:2px solid rgba(255,255,255,.9);box-shadow:0 2px 6px rgba(15,39,74,.08);
}
#crm-leads-page .crm-board-card__identity-copy{min-width:0}
#crm-leads-page .crm-board-card__title{
    color:var(--crm-text);font-size:15px;font-weight:700;line-height:1.35;letter-spacing:-.01em;
    display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
#crm-leads-page .crm-board-card__company{
    margin-top:2px;font-size:11px;font-weight:500;color:var(--crm-text-muted);
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
#crm-leads-page .crm-board-card__contacts{
    display:flex;flex-direction:column;gap:5px;margin-bottom:10px;
}
#crm-leads-page .crm-board-card__contact{
    display:inline-flex;align-items:center;gap:6px;min-width:0;max-width:100%;
    padding:4px 8px;border-radius:8px;background:var(--crm-surface-sunken);
    color:var(--crm-text-muted);font-size:11px;font-weight:500;line-height:1.3;
}
#crm-leads-page .crm-board-card__contact iconify-icon{flex-shrink:0;font-size:14px;color:var(--crm-brand);opacity:.85}
#crm-leads-page .crm-board-card__contact span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#crm-leads-page .crm-board-card__contact--empty{background:transparent;padding-left:0;font-style:italic}
#crm-leads-page .crm-board-card__tags{
    display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-bottom:10px;
}
#crm-leads-page .crm-board-card__form-name{
    display:inline-flex;align-items:center;gap:4px;min-width:0;max-width:100%;
    padding:3px 8px;border-radius:999px;background:rgba(15,39,74,.06);color:var(--crm-text-muted);
    font-size:10px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
#crm-leads-page .crm-board-card__form-name iconify-icon{font-size:12px;color:var(--crm-brand);flex-shrink:0}
#crm-leads-page .crm-board-card__followup{
    display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:999px;
    background:var(--crm-surface-sunken);font-size:10px;font-weight:600;color:var(--crm-text-muted);
}
#crm-leads-page .crm-board-card__followup iconify-icon{font-size:12px}
#crm-leads-page .crm-board-card__followup.is-attention{background:#FFEBE6;color:#BF2600}
#crm-leads-page .crm-board-card__record-meta{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:6px;
    margin-top:auto;padding-top:10px;margin-bottom:10px;
    border-top:1px dashed var(--crm-border);
    color:var(--crm-text-muted);font-size:10px;font-weight:600;
}
#crm-leads-page .crm-board-card__record-note{font-style:italic;opacity:.85}
#crm-leads-page .crm-lead-avatar{
    width:28px;height:28px;flex:0 0 28px;border-radius:50%;
    display:grid;place-items:center;
    background:linear-gradient(135deg,var(--crm-brand-soft),rgba(197,168,109,.18));
    color:var(--crm-brand);font-size:10px;font-weight:700;box-shadow:none;
}
#crm-leads-page .crm-lead-avatar--assignee{width:24px;height:24px;flex:0 0 24px;font-size:9px}
#crm-leads-page .crm-board-card__flag{
    width:24px;height:24px;border-radius:8px;display:grid;place-items:center;
    font-size:13px;flex:0 0 24px;
}
#crm-leads-page .crm-board-card__flag.is-converted{background:#E3FCEF;color:#006644}
#crm-leads-page .crm-board-card__flag.is-attention{background:#FFEBE6;color:#BF2600}
#crm-leads-page .crm-board-card__footer{
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    padding-top:12px;border-top:1px solid var(--crm-border);flex-shrink:0;
}
#crm-leads-page .crm-board-card__footer-left,
#crm-leads-page .crm-board-card__footer-right{display:flex;align-items:center;min-width:0}
#crm-leads-page .crm-board-card__footer-right{justify-content:flex-end;max-width:56%}
#crm-leads-page .crm-board-card .crm-inline-control{max-width:100%}
#crm-leads-page .crm-board-card .crm-inline-trigger{
    min-width:0;max-width:148px;min-height:30px;padding:4px 10px!important;
    border-radius:999px!important;font-size:11px!important;font-weight:600!important;
    background:var(--crm-surface)!important;border-color:var(--crm-border)!important;
}
#crm-leads-page .crm-board-card .crm-inline-control--owner .crm-inline-trigger{max-width:168px}
#crm-leads-page .crm-board-card .crm-inline-trigger__icon{font-size:13px!important}
#crm-leads-page .crm-board-card .crm-inline-trigger__label{
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:92px;
}
#crm-leads-page .crm-board-card .crm-inline-control--owner .crm-inline-trigger__label{max-width:100px}
#crm-leads-page .crm-board-card__assignee-static{
    display:inline-flex;align-items:center;gap:7px;min-width:0;color:var(--crm-text-muted);font-size:11px;font-weight:600;
}
#crm-leads-page .crm-board-card__assignee-static span:last-child{
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
}
#crm-leads-page .crm-board-card__body{margin-bottom:10px}
#crm-leads-page .crm-board-card__meta{color:var(--crm-text-muted);font-size:11px;margin-top:4px}
#crm-leads-page .crm-board-card__source-row{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:8px}
#crm-leads-page .crm-board-empty{
    flex:0 0 auto;width:100%;
    min-height:72px;border:1px dashed var(--crm-border-strong);border-radius:var(--crm-radius-sm);
    display:grid;place-items:center;gap:4px;color:var(--crm-text-muted);font-size:11px;background:transparent;
}

#crm-leads-page .crm-filter-chip--form iconify-icon{font-size:14px;color:var(--crm-brand)}

.crm-source-badge{
    display:inline-flex;align-items:center;gap:5px;max-width:100%;
    padding:2px 8px;border-radius:999px;border:1px solid transparent;
    font-size:10px;font-weight:700;letter-spacing:.02em;white-space:nowrap;
}
.crm-source-badge iconify-icon{font-size:12px;flex-shrink:0}
.crm-source-badge--compact{padding:1px 7px;font-size:10px}
.crm-source-badge--form-submission{background:rgba(8,145,178,.12);color:#0e7490;border-color:rgba(8,145,178,.18)}
.crm-source-badge--facebook-lead-ads{background:rgba(37,99,235,.1);color:#1d4ed8;border-color:rgba(37,99,235,.16)}
.crm-source-badge--tiktok-lead-ads{background:rgba(15,23,42,.08);color:#0f172a;border-color:rgba(15,23,42,.12)}
.crm-source-badge--student-admission{background:rgba(22,163,74,.12);color:#15803d;border-color:rgba(22,163,74,.18)}
.crm-source-badge--file-import{background:rgba(197,168,109,.18);color:#9a7b42;border-color:rgba(197,168,109,.28)}
.crm-source-badge--manual{background:var(--crm-surface-sunken);color:var(--crm-text-muted);border-color:var(--crm-border)}

.crm-form-preview{display:grid;gap:8px;margin:0;padding:0}
.crm-form-preview__row{
    display:grid;grid-template-columns:minmax(96px,.9fr) minmax(0,1.4fr);gap:8px;
    padding:8px 10px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);background:var(--crm-surface-sunken);
}
.crm-form-preview__row dt{margin:0;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--crm-text-muted)}
.crm-form-preview__row dd{margin:0;font-size:12px;font-weight:500;color:var(--crm-text);line-height:1.4;word-break:break-word}
.crm-form-preview__empty{margin:0;font-size:12px;color:var(--crm-text-muted)}

.crm-lead-panel__section--form .crm-lead-panel__section-body{padding:12px}
.crm-lead-panel__section-link{font-size:11px;font-weight:600;color:var(--crm-link, var(--crm-brand));text-decoration:none}
.crm-lead-panel__section-link:hover{text-decoration:underline}
.crm-lead-panel__form-meta{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:10px}
.crm-lead-panel__form-name{
    display:inline-flex;align-items:center;gap:5px;padding:2px 8px;border-radius:999px;
    background:var(--crm-brand-soft);color:var(--crm-brand);font-size:11px;font-weight:600;
}
.crm-lead-panel__form-date{font-size:11px;color:var(--crm-text-muted)}

#crm-leads-page .crm-board-card--submission{
    border-style:dashed;border-color:rgba(8,145,178,.35);background:linear-gradient(180deg,rgba(8,145,178,.04),var(--crm-surface));
}
#crm-leads-page .crm-board-column[data-status="new"] .crm-board-card__priority-rail{background:#8B5CF6}
#crm-leads-page .crm-board-column[data-status="pending"] .crm-board-card__priority-rail{background:#D97706}
#crm-leads-page .crm-board-column[data-status="enrolled"] .crm-board-card__priority-rail{background:#16A34A}
#crm-leads-page .crm-board-column[data-status="not_interested"] .crm-board-card__priority-rail{background:#DC2626}
#crm-leads-page .crm-board-column[data-status="spam"] .crm-board-card__priority-rail{background:#64748B}
#crm-leads-page .crm-board-card__priority-rail--submission{background:#0891b2}
#crm-leads-page .crm-board-card__submission-badge{
    display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;
    background:rgba(8,145,178,.12);color:#0e7490;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;
}
#crm-leads-page .crm-board-card__flag.is-pending{background:#FFF7D6;color:#974F0C}
#crm-leads-page .crm-board-card__submission-preview{
    margin-top:8px;font-size:10px;line-height:1.4;color:var(--crm-text-muted);
}
#crm-leads-page .crm-board-card__submitted-at{
    display:inline-flex;align-items:center;gap:4px;font-size:10px;font-weight:600;color:var(--crm-text-muted);
}
#crm-leads-page .crm-board-card__submitted-at iconify-icon{font-size:12px}
#crm-leads-page .crm-board-card__convert-form{margin:0}
#crm-leads-page .crm-board-card__convert-btn{
    min-height:26px;padding:2px 10px;border:1px solid rgba(8,145,178,.25);border-radius:999px;
    background:rgba(8,145,178,.1);color:#0e7490;font-size:10px;font-weight:700;cursor:pointer;
}
#crm-leads-page .crm-board-card__convert-btn:hover{background:rgba(8,145,178,.18);border-color:rgba(8,145,178,.35)}
#crm-leads-page .crm-lead-avatar--submission{background:rgba(8,145,178,.12);color:#0e7490}
#crm-leads-page .crm-list-action.is-convert{color:#0e7490}
#crm-leads-page .crm-list-action.is-convert:hover{background:rgba(8,145,178,.12);color:#0e7490}

.crm-submission-panel .crm-lead-panel__alert{
    background:linear-gradient(135deg,rgba(8,145,178,.08),rgba(197,168,109,.08));color:#0e7490;border-bottom:1px solid rgba(8,145,178,.15);
}
.crm-submission-panel .crm-lead-panel__alert strong{display:block;color:var(--crm-text)}
.crm-submission-panel .crm-lead-panel__alert span{color:var(--crm-text-muted)}

/* List table */
#crm-leads-page .crm-leads-list-shell{padding:0 16px 16px}
#crm-leads-page .crm-list-bulk-bar{
    display:flex;flex-wrap:wrap;align-items:center;gap:10px 14px;
    margin:0 0 10px;padding:12px 14px;border:1px solid rgba(15,39,74,.15);border-radius:12px;
    background:linear-gradient(135deg,var(--crm-brand-soft),rgba(197,168,109,.12));
}
#crm-leads-page .crm-list-bulk-bar[hidden]{display:none!important}
#crm-leads-page .crm-list-bulk-bar__summary{display:inline-flex;align-items:baseline;gap:4px;color:var(--crm-brand);font-size:12px;font-weight:500}
#crm-leads-page .crm-list-bulk-bar__summary strong{font-size:14px;font-weight:700;font-variant-numeric:tabular-nums}
#crm-leads-page .crm-list-bulk-bar__actions{display:flex;flex-wrap:wrap;align-items:center;gap:8px;flex:1 1 auto}
#crm-leads-page .crm-list-bulk-bar__field{display:inline-flex;align-items:center;gap:6px}
#crm-leads-page .crm-list-bulk-bar__field>span{font-size:11px;font-weight:600;color:var(--crm-text-muted);text-transform:uppercase;letter-spacing:.04em}
#crm-leads-page .crm-list-bulk-bar__field select{min-width:128px;height:28px;border:1px solid var(--crm-border-strong);border-radius:var(--crm-radius-sm);font-size:12px;background:var(--crm-surface)}
#crm-leads-page .crm-list-bulk-bar__btn{
    min-height:28px;padding:2px 10px;border:1px solid var(--crm-link, var(--crm-brand));border-radius:var(--crm-radius-sm);
    background:var(--crm-link, var(--crm-brand));color:#fff;font-size:12px;font-weight:600;cursor:pointer;
}
#crm-leads-page .crm-list-bulk-bar__btn:hover:not(:disabled){background:var(--crm-brand-hover);border-color:var(--crm-brand-hover)}
#crm-leads-page .crm-list-bulk-bar__btn:disabled{opacity:.45;cursor:not-allowed}
#crm-leads-page .crm-list-bulk-bar__divider{width:1px;height:22px;background:var(--crm-border)}
#crm-leads-page .crm-list-bulk-bar__clear{
    display:inline-flex;align-items:center;gap:4px;padding:4px 8px;border:0;border-radius:var(--crm-radius-sm);
    background:transparent;color:var(--crm-text-muted);font-size:12px;font-weight:500;cursor:pointer;
}
#crm-leads-page .crm-list-bulk-bar__clear:hover{background:rgba(9,30,66,.06);color:var(--crm-text)}
#crm-leads-page .crm-list-status-rail{
    margin:12px 0 10px;padding:14px 14px 12px;border:1px solid var(--crm-border);border-radius:12px;
    background:linear-gradient(180deg,var(--crm-surface-sunken),var(--crm-surface));
    transition:border-color .15s ease,box-shadow .15s ease,background .15s ease;
    overflow:visible;
}
#crm-leads-page .crm-list-status-rail.is-active,
#crm-leads-page.is-dragging-lead .crm-list-status-rail{
    position:sticky;top:8px;z-index:4;
    border-color:rgba(15,39,74,.22);background:var(--crm-surface);
    box-shadow:0 10px 28px rgba(15,39,74,.1);
}
#crm-leads-page .crm-list-status-rail__hint{
    display:flex;align-items:center;gap:8px;margin-bottom:10px;
    color:var(--crm-text-muted);font-size:12px;font-weight:600;
}
#crm-leads-page .crm-list-status-rail__zones{display:flex;flex-wrap:wrap;gap:8px;align-items:center;overflow:visible;padding-top:4px}
#crm-leads-page .crm-list-status-drop{
    display:inline-flex;align-items:center;padding:6px 12px;border:1px dashed var(--crm-border-strong);border-radius:999px;
    background:var(--crm-surface);color:var(--crm-text-muted);text-decoration:none;
    font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.02em;cursor:pointer;
    transition:transform .12s ease,border-color .12s ease,background .12s ease,color .12s ease,box-shadow .12s ease;
}
#crm-leads-page .crm-list-status-drop.is-filter-active{
    border-style:solid;box-shadow:0 0 0 2px rgba(37,99,235,.18);
}
#crm-leads-page .crm-list-status-drop:hover:not(.is-drag-over){
    transform:translateY(-1px);border-color:var(--crm-link,var(--crm-brand));color:var(--crm-link,var(--crm-brand));
}
#crm-leads-page .crm-filter-tag{
    cursor:pointer;text-decoration:none;transition:opacity .12s ease,transform .12s ease,box-shadow .12s ease;
}
#crm-leads-page .crm-filter-tag:hover{
    opacity:.92;transform:translateY(-1px);box-shadow:0 2px 8px rgba(15,39,74,.08);
}
#crm-leads-page .crm-filter-bulk-bar{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;
    margin:0 0 14px;padding:12px 14px;border:1px solid rgba(37,99,235,.22);border-radius:12px;
    background:linear-gradient(90deg,rgba(37,99,235,.08),rgba(37,99,235,.03));box-shadow:0 6px 18px rgba(15,39,74,.05);
}
#crm-leads-page .crm-filter-bulk-bar__summary{
    display:flex;align-items:center;gap:8px;color:var(--crm-text);font-size:13px;font-weight:600;
}
#crm-leads-page .crm-filter-bulk-bar__summary iconify-icon{color:#2563eb;font-size:18px}
#crm-leads-page .crm-filter-bulk-bar__actions{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
#crm-leads-page .crm-filter-bulk-bar__field{display:flex;align-items:center;gap:8px;font-size:12px;font-weight:600;color:var(--crm-text-muted)}
#crm-leads-page .crm-filter-bulk-bar__field .form-select{min-width:150px}
#crm-leads-page .crm-filter-bulk-bar__btn{
    border:0;border-radius:8px;padding:7px 14px;background:#2563eb;color:#fff;font-size:12px;font-weight:700;cursor:pointer;
}
#crm-leads-page .crm-filter-bulk-bar__btn:disabled{opacity:.45;cursor:not-allowed}
#crm-leads-page .crm-filter-bulk-bar__divider{width:1px;height:24px;background:var(--crm-border-strong)}
#crm-leads-page.is-dragging-lead .crm-list-status-drop{border-style:solid}
#crm-leads-page .crm-list-status-drop[data-status="new"]{background:#F5F3FF;color:#6D28D9;border-color:#8B5CF6}
#crm-leads-page .crm-list-status-drop[data-status="pending"]{background:#FFFBEB;color:#B45309;border-color:#D97706}
#crm-leads-page .crm-list-status-drop[data-status="enrolled"]{background:#F0FDF4;color:#15803D;border-color:#16A34A}
#crm-leads-page .crm-list-status-drop[data-status="not_interested"]{background:#FEF2F2;color:#B91C1C;border-color:#DC2626}
#crm-leads-page .crm-list-status-drop[data-status="spam"]{background:#F1F5F9;color:#475569;border-color:#64748B}
#crm-leads-page .crm-list-status-drop.is-drag-over{
    transform:translateY(-1px) scale(1.03);
    border-color:var(--crm-link, var(--crm-brand))!important;
    background:var(--crm-brand-soft)!important;
    color:var(--crm-link, var(--crm-brand))!important;
    box-shadow:0 4px 14px rgba(15,39,74,.12);
}
#crm-leads-page .crm-leads-table{
    border:0;border-radius:0;background:transparent;overflow:visible;
    box-shadow:none;
}
#crm-leads-page .crm-leads-table__head,
#crm-leads-page .crm-list-row{
    display:grid;
    grid-template-columns:28px 22px minmax(260px,2.4fr) minmax(120px,.8fr) minmax(130px,.85fr) minmax(104px,.68fr) minmax(88px,.55fr) 76px;
    gap:10px;align-items:center;
    box-sizing:border-box;
    padding:0 14px;
    width:100%;
}
#crm-leads-page .crm-leads-table__head{
    position:sticky;top:0;z-index:3;min-height:40px;padding-top:10px;padding-bottom:10px;
    color:var(--crm-text-muted);font-size:10px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;
    background:var(--crm-surface);border:1px solid var(--crm-border);border-radius:12px;
    margin-bottom:14px;box-shadow:0 4px 14px rgba(15,39,74,.03);
}
#crm-leads-page .crm-leads-table__head > span{
    min-width:0;display:flex;align-items:center;
}
#crm-leads-page .crm-leads-table__select{display:flex;align-items:center;justify-content:center}
#crm-leads-page .crm-leads-list{
    display:flex;flex-direction:column;gap:18px;
    padding:0;background:transparent;border-radius:0;overflow:visible;
}
#crm-leads-page .crm-list-status-group{
    display:flex;flex-direction:column;
    border:1px solid var(--crm-border);border-radius:14px;overflow:hidden;
    background:var(--crm-surface);
    box-shadow:0 6px 18px rgba(15,39,74,.04);
    box-sizing:border-box;width:100%;
}
#crm-leads-page .crm-list-status-group + .crm-list-status-group{
    margin-top:0;
}
#crm-leads-page .crm-list-status-group__head{
    display:flex;align-items:center;justify-content:flex-start;gap:12px;
    min-height:0;padding:14px 18px 12px;
    background:var(--crm-surface);border-bottom:1px solid var(--crm-border);
    position:static;top:auto;z-index:auto;
}
#crm-leads-page .crm-list-status-group__title{display:flex;align-items:center;gap:12px;min-width:0;cursor:pointer;user-select:none}
#crm-leads-page .crm-list-status-group__caret{
    flex:0 0 26px;width:26px;height:26px;padding:0;margin-left:-6px;
    display:inline-grid;place-items:center;border:0;border-radius:6px;
    background:transparent;color:var(--crm-text-muted);cursor:pointer;
    transition:background .12s ease,color .12s ease;
}
#crm-leads-page .crm-list-status-group__title:hover .crm-list-status-group__caret{background:var(--crm-surface-sunken);color:var(--crm-text)}
#crm-leads-page .crm-list-status-group__caret:focus-visible{outline:2px solid currentColor;outline-offset:1px}
#crm-leads-page .crm-list-status-group__caret svg{transform:rotate(90deg);transition:transform .28s cubic-bezier(.4,0,.2,1)}
#crm-leads-page .crm-list-status-group.is-folded .crm-list-status-group__caret svg{transform:none}
#crm-leads-page .crm-list-status-group.is-folding > *{flex-shrink:0}
#crm-leads-page .crm-list-status-group.is-folded:not(.is-folding) .crm-list-status-group__head{border-bottom:0}
#crm-leads-page .crm-list-status-group.is-folded:not(.is-folding) > .crm-list-status-group__rows,
#crm-leads-page .crm-list-status-group.is-folded:not(.is-folding) > .crm-list-status-group__footer{display:none}
@media (prefers-reduced-motion:reduce){
    #crm-leads-page .crm-list-status-group__caret svg{transition:none}
}
#crm-leads-page .crm-list-status-group__label{
    font-size:22px;font-weight:750;letter-spacing:-.02em;text-transform:none;line-height:1.15;color:var(--crm-text);
}
#crm-leads-page .crm-list-status-group__count{
    min-width:28px;height:26px;padding:0 10px;border-radius:999px;
    display:inline-grid;place-items:center;background:var(--crm-surface-sunken);
    border:1px solid var(--crm-border);color:var(--crm-text-muted);
    font-size:13px;font-weight:700;font-variant-numeric:tabular-nums;
}
#crm-leads-page .crm-list-status-group__rows{display:flex;flex-direction:column;background:var(--crm-surface)}
#crm-leads-page .crm-list-status-group__rows > .crm-list-row.is-group-collapsed{display:none!important}
#crm-leads-page .crm-list-status-group__footer{
    display:flex;align-items:center;justify-content:flex-end;gap:10px;
    padding:10px 16px 12px;margin:0;
    border-top:1px solid var(--crm-border);
    background:var(--crm-surface-sunken);
}
#crm-leads-page .crm-list-status-group__footer:has([data-crm-list-see-more][hidden]):has([data-crm-list-show-less][hidden]){
    display:none;
}
#crm-leads-page .crm-list-status-group__more-btn,
#crm-leads-page .crm-list-status-group__less-btn{
    display:inline-flex;align-items:center;justify-content:center;gap:6px;
    min-height:34px;padding:7px 14px;border:1px solid var(--crm-border);border-radius:8px;
    background:var(--crm-surface);color:var(--crm-text);font-size:12px;font-weight:650;
    cursor:pointer;transition:background .12s ease,border-color .12s ease,color .12s ease;
    white-space:nowrap;box-shadow:0 1px 2px rgba(15,39,74,.04);
}
#crm-leads-page .crm-list-status-group__more-btn:hover,
#crm-leads-page .crm-list-status-group__more-btn:focus-visible,
#crm-leads-page .crm-list-status-group__less-btn:hover,
#crm-leads-page .crm-list-status-group__less-btn:focus-visible{
    background:#fff;border-color:var(--crm-border-strong);outline:none;
}
#crm-leads-page .crm-list-status-group__more-btn[hidden],
#crm-leads-page .crm-list-status-group__less-btn[hidden]{display:none!important}
#crm-leads-page .crm-list-status-group__more-btn.is-busy{opacity:.7;cursor:wait}
#crm-leads-page .crm-list-status-group__more-remaining{color:var(--crm-text-muted);font-weight:600}
#crm-leads-page .crm-list-status-group__head[data-status="new"] .crm-list-status-group__label{color:#8B5CF6}
#crm-leads-page .crm-list-status-group__head[data-status="pending"] .crm-list-status-group__label{color:#D97706}
#crm-leads-page .crm-list-status-group__head[data-status="enrolled"] .crm-list-status-group__label{color:#16A34A}
#crm-leads-page .crm-list-status-group__head[data-status="not_interested"] .crm-list-status-group__label{color:#DC2626}
#crm-leads-page .crm-list-status-group__head[data-status="spam"] .crm-list-status-group__label{color:#64748B}
#crm-leads-page .crm-list-status-group__head[data-status="form_intake"] .crm-list-status-group__label{color:#0891b2}
#crm-leads-page .crm-list-row{
    position:relative;min-height:72px;padding-top:10px;padding-bottom:10px;border-bottom:1px solid var(--crm-border);
    cursor:grab;transition:background .12s ease;background:var(--crm-surface);
}
#crm-leads-page .crm-list-row[draggable="true"]:active{cursor:grabbing}
#crm-leads-page .crm-list-status-group__rows > .crm-list-row:first-child{padding-top:12px}
#crm-leads-page .crm-list-status-group__rows > .crm-list-row:last-child{border-bottom:0}
#crm-leads-page .crm-list-row__priority-rail{
    position:absolute;left:0;top:0;bottom:0;width:4px;border-radius:0;
}
#crm-leads-page .crm-list-row--status-new .crm-list-row__priority-rail{background:#8B5CF6}
#crm-leads-page .crm-list-row--status-pending .crm-list-row__priority-rail{background:#D97706}
#crm-leads-page .crm-list-row--status-enrolled .crm-list-row__priority-rail{background:#16A34A}
#crm-leads-page .crm-list-row--status-not_interested .crm-list-row__priority-rail{background:#DC2626}
#crm-leads-page .crm-list-row--status-spam .crm-list-row__priority-rail{background:#64748B}
#crm-leads-page .crm-list-row--intake .crm-list-row__priority-rail--intake{background:#0891b2}
#crm-leads-page .crm-list-row:hover,#crm-leads-page .crm-list-row:focus-visible{background:var(--crm-surface-sunken);outline:none}
#crm-leads-page .crm-list-row.is-selected{
    background:linear-gradient(90deg,rgba(37,99,235,.1),rgba(37,99,235,.04));
    box-shadow:inset 3px 0 0 rgba(37,99,235,.55);
}
#crm-leads-page .crm-list-row.is-selected:hover{background:linear-gradient(90deg,rgba(37,99,235,.14),rgba(37,99,235,.06))}
#crm-leads-page .crm-list-row.is-drag-armed{
    background:linear-gradient(90deg,rgba(37,99,235,.16),rgba(37,99,235,.08))!important;
    box-shadow:inset 4px 0 0 #2563eb,0 6px 20px rgba(37,99,235,.18)!important;
    cursor:grab;position:relative;z-index:2;user-select:none;-webkit-user-select:none;
}
#crm-leads-page .crm-list-row.is-dragging{
    opacity:.62;cursor:grabbing;
    box-shadow:0 4px 12px rgba(15,39,74,.12);
}
#crm-leads-page .crm-list-row.is-reorder-over{
    background:linear-gradient(90deg,rgba(37,99,235,.08),rgba(37,99,235,.03))!important;
    box-shadow:inset 0 2px 0 #2563eb;
}
#crm-leads-page.crm-list-drop-mode{user-select:none;-webkit-user-select:none}
#crm-leads-page.crm-list-drop-mode .crm-list-status-rail{
    border-color:rgba(37,99,235,.35);box-shadow:0 8px 24px rgba(37,99,235,.12);
}
#crm-leads-page.crm-list-drop-mode .crm-list-status-rail__hint{color:#2563eb}
#crm-leads-page.crm-list-drop-mode .crm-list-status-drop{
    cursor:pointer;transform:translateY(0);animation:crm-drop-pulse 1.4s ease-in-out infinite;
}
#crm-leads-page.crm-list-drop-mode .crm-list-status-drop.is-drag-over{
    animation:none;transform:translateY(-2px) scale(1.05);
    border-color:#2563eb!important;background:rgba(37,99,235,.14)!important;color:#1d4ed8!important;
    box-shadow:0 6px 18px rgba(37,99,235,.22)!important;
}
@keyframes crm-drop-pulse{
    0%,100%{box-shadow:0 0 0 0 rgba(37,99,235,.18)}
    50%{box-shadow:0 0 0 4px rgba(37,99,235,.12)}
}
#crm-leads-page .crm-list-row.is-status-updated{background:#E3FCEF}
#crm-leads-page .crm-submission-row{background:linear-gradient(90deg,rgba(8,145,178,.04),var(--crm-surface))}
#crm-leads-page .crm-list-row__select{display:flex;align-items:center;justify-content:center}
#crm-leads-page .crm-list-row__select--spacer{visibility:hidden}
#crm-leads-page .crm-list-select,#crm-leads-page .crm-list-select-all{
    appearance:none;-webkit-appearance:none;
    width:18px;height:18px;margin:0;flex:0 0 18px;
    border:2px solid var(--crm-border-strong);border-radius:5px;
    background:var(--crm-surface);cursor:pointer;
    display:inline-grid;place-items:center;
    transition:background .12s ease,border-color .12s ease,box-shadow .12s ease;
}
#crm-leads-page .crm-list-select:hover,#crm-leads-page .crm-list-select-all:hover{
    border-color:var(--crm-brand);
}
#crm-leads-page .crm-list-select:checked,#crm-leads-page .crm-list-select-all:checked{
    background:var(--crm-link, var(--crm-brand));
    border-color:var(--crm-link, var(--crm-brand));
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none'%3E%3Cpath d='M3.5 8.2 6.4 11 12.5 4.8' stroke='white' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat:no-repeat;background-position:center;background-size:12px 12px;
    box-shadow:0 0 0 3px var(--crm-brand-soft);
}
#crm-leads-page .crm-list-select:indeterminate,#crm-leads-page .crm-list-select-all:indeterminate{
    background:var(--crm-brand-soft);
    border-color:var(--crm-link, var(--crm-brand));
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='none'%3E%3Cpath d='M4 8h8' stroke='%230f274a' stroke-width='2' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat:no-repeat;background-position:center;background-size:12px 12px;
}
#crm-leads-page .crm-list-row.crm-lead-row:nth-child(even){background:rgba(9,30,66,.018)}
#crm-leads-page .crm-list-row.crm-lead-row:nth-child(even):hover{background:var(--crm-surface-sunken)}
#crm-leads-page .crm-list-row .crm-inline-trigger{
    min-width:0;max-width:100%;min-height:28px;padding:3px 8px!important;
    border-radius:999px!important;font-size:11px!important;font-weight:600!important;
}
#crm-leads-page .crm-list-row .crm-inline-control--owner .crm-inline-trigger__label{max-width:72px}
#crm-leads-page .crm-list-row .crm-inline-trigger__label{
    overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:84px;
}
#crm-leads-page.crm-list-view .crm-leads-list-shell + .crm-leads-pagination{
    margin:-1px 16px 16px;border:1px solid var(--crm-border);border-top:0;
    border-radius:0 0 14px 14px;box-shadow:0 8px 24px rgba(15,39,74,.04);
}
#crm-leads-page.crm-board-view .crm-leads-pagination{
    margin:0 16px 16px;border:1px solid var(--crm-border);border-radius:14px;
    background:linear-gradient(180deg,var(--crm-surface),var(--crm-surface-sunken));
    box-shadow:0 8px 24px rgba(15,39,74,.04);
}
#crm-leads-page .crm-list-row__handle{
    display:grid;place-items:center;width:22px;height:22px;color:var(--crm-text-muted);font-size:16px;
    opacity:.35;pointer-events:none;transition:opacity .12s ease,color .12s ease;
}
#crm-leads-page .crm-list-row__handle--spacer{visibility:hidden}
#crm-leads-page .crm-list-row:hover .crm-list-row__handle,
#crm-leads-page .crm-list-row.is-drag-armed .crm-list-row__handle{opacity:1;color:var(--crm-brand)}
#crm-leads-page .crm-list-row.is-drag-armed .crm-list-row__handle{color:#2563eb}
#crm-leads-page .crm-list-row__identity{display:flex;align-items:flex-start;gap:10px;min-width:0}
#crm-leads-page .crm-lead-avatar--list{width:36px;height:36px;font-size:12px;flex-shrink:0}
#crm-leads-page .crm-list-row__identity-copy{display:grid;gap:4px;min-width:0}
#crm-leads-page .crm-list-row__name-row{display:flex;flex-wrap:wrap;align-items:center;gap:6px;min-width:0}
#crm-leads-page .crm-list-row__name{font-size:15px;font-weight:700;color:var(--crm-text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:100%}
#crm-leads-page .crm-list-row__id{font-size:11px;font-weight:700;color:var(--crm-text-muted);letter-spacing:.02em}
#crm-leads-page .crm-list-row__attention{display:inline-flex;color:#ea580c;font-size:14px}
#crm-leads-page .crm-list-row__contact-line{display:flex;flex-wrap:wrap;align-items:center;gap:8px 12px;min-width:0}
#crm-leads-page .crm-list-row__contact{
    display:inline-flex;align-items:center;gap:4px;min-width:0;color:var(--crm-text-muted);font-size:12.5px;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
#crm-leads-page .crm-list-row__contact iconify-icon{font-size:13px;flex-shrink:0;color:var(--crm-text-muted)}
#crm-leads-page .crm-list-row__contact--muted{font-style:italic}
#crm-leads-page .crm-list-row__tags{display:flex;flex-wrap:wrap;align-items:center;gap:6px}
#crm-leads-page .crm-list-row__form-name{font-size:10px;font-weight:600;color:var(--crm-text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px}
#crm-leads-page a.crm-list-row__form-name:hover{color:var(--crm-link,var(--crm-brand))}
#crm-leads-page .crm-category-badge--compact{padding:1px 7px;font-size:10px}
#crm-leads-page .crm-list-row__intake-badge{
    padding:2px 8px;border-radius:999px;background:#FFF7D6;color:#974F0C;font-size:10px;font-weight:700;
}
#crm-leads-page .crm-list-row__field{display:flex;align-items:center;min-width:0}
#crm-leads-page .crm-list-row__field .crm-inline-control{width:100%;max-width:100%}
#crm-leads-page .crm-list-row__assignee{
    display:inline-flex;align-items:center;gap:5px;min-width:0;color:var(--crm-text-muted);font-size:12px;font-weight:500;
    white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
}
#crm-leads-page .crm-list-row__assignee iconify-icon{font-size:14px;flex-shrink:0}
#crm-leads-page .crm-list-row__assignee--muted{color:var(--crm-text-muted)}
#crm-leads-page .crm-list-row__empty{color:var(--crm-text-muted);font-size:12px}
#crm-leads-page .crm-list-row__field--date{display:flex;flex-direction:column;align-items:flex-start;gap:1px}
#crm-leads-page .crm-list-row__date{font-size:12px;font-weight:600;color:var(--crm-text)}
#crm-leads-page .crm-list-row__date-sub{font-size:10px;color:var(--crm-text-muted)}
#crm-leads-page .crm-list-row__actions{display:flex;align-items:center;justify-content:flex-end;gap:4px}
#crm-leads-page .crm-list-row__action-group{display:flex;align-items:center;gap:2px;opacity:0;transition:opacity .12s ease}
#crm-leads-page .crm-list-row:hover .crm-list-row__action-group,#crm-leads-page .crm-list-row:focus-within .crm-list-row__action-group{opacity:1}
#crm-leads-page .crm-list-row__chevron{
    display:grid;place-items:center;width:24px;height:24px;padding:0;border:0;border-radius:8px;
    background:transparent;color:var(--crm-text-muted);font-size:16px;cursor:pointer;
    transition:background .1s ease,color .1s ease;
}
#crm-leads-page .crm-list-row__chevron:hover,#crm-leads-page .crm-list-row__chevron:focus-visible{background:var(--crm-brand-soft);color:var(--crm-brand);outline:none}
#crm-leads-page .crm-list-row:hover .crm-list-row__chevron{color:var(--crm-brand)}
#crm-leads-page .crm-list-action{
    width:28px;height:28px;border:0;border-radius:8px;display:grid;place-items:center;
    background:transparent;color:var(--crm-text-muted);transition:background .1s ease,color .1s ease;
}
#crm-leads-page .crm-list-action:hover{background:var(--crm-surface-sunken);color:var(--crm-text)}
#crm-leads-page .crm-list-action.is-delete:hover{background:#FFEBE6;color:#BF2600}
#crm-leads-page .crm-list-action.is-convert{color:#0e7490}
#crm-leads-page .crm-list-action.is-convert:hover{background:rgba(8,145,178,.12);color:#0e7490}
#crm-leads-page .crm-leads-list-empty{
    display:grid;place-items:center;gap:6px;padding:48px 16px;color:var(--crm-text-muted);text-align:center;
}
#crm-leads-page .crm-leads-list-empty strong{color:var(--crm-text);font-size:var(--crm-text-base);font-weight:600}

/* Pagination */
#crm-leads-page .crm-leads-pagination{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px 18px;
    margin:0;padding:14px 18px;border-top:1px solid var(--crm-border);background:var(--crm-surface-sunken);
}
#crm-leads-page .crm-leads-pagination__meta{display:flex;flex-wrap:wrap;align-items:center;gap:12px 18px;min-width:0}
#crm-leads-page .crm-leads-pagination__summary{
    display:flex;flex-wrap:wrap;align-items:baseline;gap:4px 6px;color:var(--crm-text-muted);font-size:13px;
}
#crm-leads-page .crm-leads-pagination__summary-label{font-weight:500}
#crm-leads-page .crm-leads-pagination__summary strong{color:var(--crm-text);font-weight:700;font-variant-numeric:tabular-nums}
#crm-leads-page .crm-leads-pagination__summary-total{color:var(--crm-text-muted)}
#crm-leads-page .crm-leads-pagination__per-page{
    display:inline-flex;align-items:center;gap:8px;padding:4px 8px 4px 10px;
    border:1px solid var(--crm-border);border-radius:999px;background:var(--crm-surface);
}
#crm-leads-page .crm-leads-pagination__per-page-label{
    display:inline-flex;align-items:center;gap:5px;color:var(--crm-text-muted);font-size:12px;font-weight:600;margin:0;
}
#crm-leads-page .crm-leads-pagination__per-page-label iconify-icon{font-size:14px;color:var(--crm-brand)}
#crm-leads-page .crm-leads-pagination__per-page-select{
    min-width:68px;height:30px;padding:0 28px 0 10px;border:1px solid var(--crm-border-strong);
    border-radius:999px;background:var(--crm-surface-sunken);color:var(--crm-text);
    font-size:12px;font-weight:700;cursor:pointer;
}
#crm-leads-page .crm-leads-pagination__nav{
    display:flex;flex-wrap:wrap;align-items:center;justify-content:flex-end;gap:6px;flex:1 1 auto;
}
#crm-leads-page .crm-leads-pagination__pages{display:inline-flex;align-items:center;gap:4px;padding:0 2px}
#crm-leads-page .crm-page-btn{
    display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:34px;padding:0 12px;
    border:1px solid var(--crm-border);border-radius:10px;background:var(--crm-surface);
    color:var(--crm-text-muted);font-size:12px;font-weight:600;text-decoration:none;
    transition:background .12s ease,border-color .12s ease,color .12s ease,box-shadow .12s ease;
}
#crm-leads-page .crm-page-btn--icon{min-width:34px;padding:0}
#crm-leads-page .crm-page-btn:hover:not(.is-disabled){background:var(--crm-brand-soft);border-color:rgba(15,39,74,.18);color:var(--crm-brand)}
#crm-leads-page .crm-page-btn.is-disabled{opacity:.45;cursor:not-allowed}
#crm-leads-page .crm-page-num{
    display:grid;place-items:center;min-width:34px;height:34px;padding:0 6px;border:1px solid transparent;
    border-radius:10px;color:var(--crm-text-muted);font-size:12px;font-weight:700;text-decoration:none;
    font-variant-numeric:tabular-nums;transition:background .12s ease,border-color .12s ease,color .12s ease;
}
#crm-leads-page .crm-page-num:hover{background:var(--crm-surface-sunken);border-color:var(--crm-border);color:var(--crm-text)}
#crm-leads-page .crm-page-num.is-active{
    border-color:var(--crm-link, var(--crm-brand));background:var(--crm-link, var(--crm-brand));color:#fff;
    box-shadow:0 4px 12px rgba(15,39,74,.16);
}
#crm-leads-page .crm-page-gap{
    display:grid;place-items:center;min-width:24px;height:34px;color:var(--crm-text-muted);font-size:14px;font-weight:700;
}

/* Drawer & lead preview panel */
.crm-lead-modal .modal-dialog{max-width:min(980px,96vw);margin:1.25rem auto}
.crm-lead-modal__dialog--maximized{max-width:min(1280px,98vw)!important;width:98vw;margin:.75rem auto}
.crm-lead-modal__dialog--maximized .crm-lead-modal__body{max-height:calc(100vh - 88px)}
.crm-lead-modal__content{border:1px solid var(--crm-border);border-radius:var(--crm-radius-md);box-shadow:0 24px 64px rgba(9,30,66,.18);overflow:hidden;background:var(--crm-surface)}
.crm-lead-modal__header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:14px 18px;border-bottom:1px solid var(--crm-border);background:var(--crm-surface)}
.crm-lead-modal__heading{min-width:0}
.crm-lead-modal__eyebrow{font-size:15px;line-height:1.3;font-weight:600;color:var(--crm-text);letter-spacing:-.01em}
.crm-lead-modal__subtitle{margin-top:2px;color:var(--crm-text-muted);font-size:12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.crm-lead-modal__actions{display:flex;align-items:center;gap:4px;flex-shrink:0}
.crm-lead-modal__action{width:34px;height:34px;padding:0;border:0;border-radius:var(--crm-radius-sm);background:transparent;color:var(--crm-text-muted);display:grid;place-items:center;cursor:pointer}
.crm-lead-modal__action:hover{background:var(--crm-surface-sunken);color:var(--crm-text)}
.crm-lead-modal__body{padding:0;background:var(--crm-surface-sunken);max-height:min(78vh,860px);overflow-y:auto}

.crm-lead-ticket{background:var(--crm-surface-sunken)}
.crm-lead-ticket__header{padding:18px 20px;background:var(--crm-surface);border-bottom:1px solid var(--crm-border)}
.crm-lead-ticket__identity{display:flex;gap:12px;align-items:flex-start}
.crm-lead-ticket__ref{font-size:11px;font-weight:600;color:var(--crm-text-muted);text-transform:uppercase;letter-spacing:.04em}
.crm-lead-ticket__title{margin:2px 0 8px;font-size:24px;line-height:1.2;font-weight:600;color:var(--crm-text);letter-spacing:-.02em}
.crm-lead-ticket__title--editable{
    display:inline-block;cursor:text;border-radius:8px;padding:2px 6px;margin-left:-6px;
    transition:background .15s ease, box-shadow .15s ease;
}
.crm-lead-ticket__title--editable:hover{background:var(--crm-brand-soft);box-shadow:0 0 0 1px rgba(97,48,204,.12)}
.crm-lead-ticket__title--editable:focus{outline:none;background:var(--crm-brand-soft);box-shadow:0 0 0 3px var(--crm-brand-soft)}
.crm-lead-ticket__title--editable.is-editing{padding:0;background:transparent;box-shadow:none}
.crm-lead-ticket__title--editable.is-busy{opacity:.65;pointer-events:none}
.crm-lead-ticket__title-input{
    width:min(100%,420px);font:inherit;font-size:24px;line-height:1.2;font-weight:600;color:var(--crm-text);
    letter-spacing:-.02em;padding:2px 8px;border:2px solid var(--crm-brand);border-radius:10px;background:#fff;
    box-shadow:0 0 0 3px var(--crm-brand-soft);
}
.crm-lead-ticket__title-hint{display:block;margin:-4px 0 8px;font-size:11px;color:var(--crm-text-muted)}
.crm-lead-ticket__contact{display:flex;flex-wrap:wrap;gap:6px}
.crm-lead-ticket__contact-chip{display:inline-flex;align-items:center;gap:5px;padding:3px 9px;border-radius:var(--crm-radius-sm);background:var(--crm-surface-sunken);color:var(--crm-text-muted);font-size:12px;text-decoration:none;max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.crm-lead-ticket__contact-chip:hover{background:var(--crm-surface-sunken);color:var(--crm-text)}
.crm-lead-ticket__controls{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:12px}
.crm-lead-ticket__alert{display:flex;gap:10px;align-items:flex-start;margin:0;padding:10px 20px;background:#FFEBE6;color:#BF2600;font-size:12px;border-bottom:1px solid #FFBDAD}
.crm-lead-ticket__alert strong{display:block;margin-bottom:2px;font-weight:600}
.crm-lead-ticket__alert span{color:#DE350B}
.crm-lead-ticket__layout{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:0;align-items:start}
.crm-lead-ticket__main{min-width:0;border-right:1px solid var(--crm-border)}
.crm-lead-ticket__toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:4px;padding:10px 20px;background:var(--crm-surface);border-bottom:1px solid var(--crm-border)}
.crm-lead-ticket__tool,.crm-lead-ticket__tool-form button{
    display:inline-flex;align-items:center;gap:6px;min-height:32px;padding:4px 10px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);
    background:var(--crm-surface);color:var(--crm-text-muted);font-size:12px;font-weight:500;cursor:pointer;text-decoration:none
}
.crm-lead-ticket__tool:hover{background:var(--crm-surface-sunken);color:var(--crm-text);border-color:var(--crm-border-strong)}
.crm-lead-ticket__tool--primary{background:var(--crm-link, var(--crm-brand));border-color:var(--crm-link, var(--crm-brand));color:#fff}
.crm-lead-ticket__tool--primary:hover{background:var(--crm-brand-hover);border-color:var(--crm-brand-hover);color:#fff}
.crm-lead-ticket__tool--success{background:#E3FCEF;border-color:#36B37E;color:#006644}
.crm-lead-ticket__tool-form{margin:0;padding:0;border:0;background:transparent}
.crm-lead-ticket__block{padding:16px 20px;border-bottom:1px solid var(--crm-border);background:var(--crm-surface)}
.crm-lead-ticket__block-head{display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:10px}
.crm-lead-ticket__block-title{display:flex;align-items:center;gap:6px;margin:0;font-size:14px;font-weight:600;color:var(--crm-text)}
.crm-lead-ticket__block-meta{font-size:11px;font-weight:500;color:var(--crm-text-muted)}
.crm-lead-ticket__block-link{font-size:11px;font-weight:600;color:var(--crm-link, var(--crm-brand));text-decoration:none}
.crm-lead-ticket__block-link:hover{text-decoration:underline}
.crm-lead-ticket__description{font-size:14px;line-height:1.55;color:var(--crm-text-muted);white-space:pre-wrap}
.crm-lead-ticket__form-meta{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-bottom:10px}
.crm-lead-ticket__form-name{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:500;color:var(--crm-text)}
.crm-lead-ticket__form-date{font-size:11px;color:var(--crm-text-muted)}
.crm-lead-ticket__empty{margin:0;color:var(--crm-text-muted);font-size:13px}
.crm-lead-ticket__show-more{display:block;width:100%;margin-top:10px;padding:8px 0;border:0;border-top:1px dashed var(--crm-border);background:transparent;color:var(--crm-link, var(--crm-brand));font-size:12px;font-weight:600;cursor:pointer;text-align:left}
.crm-lead-ticket__show-more:hover{text-decoration:underline}
.crm-lead-ticket__sidebar{padding:16px 18px;background:var(--crm-surface-sunken);position:sticky;top:0}
.crm-lead-ticket__sidebar-title{margin:0 0 12px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:.05em;color:var(--crm-text-muted)}
.crm-lead-ticket__properties{display:grid;gap:10px;margin:0}
.crm-lead-ticket__property{display:grid;gap:3px;padding:8px 10px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);background:var(--crm-surface)}
.crm-lead-ticket__property dt{margin:0;font-size:10px;font-weight:700;color:var(--crm-text-muted);text-transform:uppercase;letter-spacing:.04em}
.crm-lead-ticket__property dd{margin:0;font-size:13px;font-weight:500;color:var(--crm-text);line-height:1.4;word-break:break-word}

.crm-ticket-comment{display:flex;gap:10px;padding:12px 0;border-bottom:1px solid var(--crm-surface-sunken)}
.crm-ticket-comment:last-child{border-bottom:0;padding-bottom:0}
.crm-ticket-comment__avatar{width:32px;height:32px;border-radius:50%;background:var(--crm-brand-soft);color:var(--crm-brand);font-size:11px;font-weight:700;display:grid;place-items:center;flex:0 0 32px}
.crm-ticket-comment__head{display:flex;align-items:center;gap:8px;margin-bottom:4px}
.crm-ticket-comment__head strong{font-size:13px;font-weight:600;color:var(--crm-text)}
.crm-ticket-comment__head time{font-size:11px;color:var(--crm-text-muted)}
.crm-ticket-comment__content{font-size:13px;line-height:1.5;color:var(--crm-text-muted);word-break:break-word}
.crm-ticket-comment__content p{margin:0 0 6px}
.crm-ticket-comment__content ul,.crm-ticket-comment__content ol{margin:0 0 6px 18px;padding:0}
.crm-mention{display:inline;padding:1px 4px;border-radius:4px;background:var(--crm-brand-soft);color:var(--crm-brand);font-weight:600}

.crm-ticket-comment-editor{margin-top:14px;padding-top:14px;border-top:1px solid var(--crm-surface-sunken)}
.crm-ticket-comment-editor__composer{display:flex;gap:10px;align-items:flex-start}
.crm-ticket-comment-editor__avatar{width:32px;height:32px;border-radius:50%;background:var(--crm-brand-soft);color:var(--crm-brand);font-size:11px;font-weight:700;display:grid;place-items:center;flex:0 0 32px}
.crm-ticket-comment-editor__field{position:relative;flex:1;min-width:0;border:2px solid var(--crm-border);border-radius:var(--crm-radius-sm);background:var(--crm-surface);overflow:hidden}
.crm-ticket-comment-editor__field:focus-within{border-color:var(--crm-link, var(--crm-brand))}
.crm-ticket-comment-editor__toolbar{display:flex;align-items:center;gap:2px;padding:6px 8px;border-bottom:1px solid var(--crm-surface-sunken);background:var(--crm-surface-sunken)}
.crm-ticket-comment-editor__tool{width:28px;height:28px;padding:0;border:0;border-radius:var(--crm-radius-sm);background:transparent;color:var(--crm-text-muted);display:grid;place-items:center;cursor:pointer}
.crm-ticket-comment-editor__tool:hover{background:var(--crm-surface);color:var(--crm-text)}
.crm-ticket-comment-editor__input{min-height:88px;max-height:220px;padding:10px 12px;font-size:13px;line-height:1.5;color:var(--crm-text);overflow-y:auto;outline:none}
.crm-ticket-comment-editor__input:empty:before{content:attr(data-placeholder);color:var(--crm-text-muted);pointer-events:none}
.crm-ticket-comment-editor__actions{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 10px;border-top:1px solid var(--crm-surface-sunken);background:var(--crm-surface-sunken)}
.crm-ticket-comment-editor__hint{font-size:11px;color:var(--crm-text-muted)}
.crm-ticket-comment-editor__hint kbd{display:inline-block;padding:1px 5px;border:1px solid var(--crm-border);border-radius:4px;background:var(--crm-surface);font-size:10px;font-family:inherit}
.crm-ticket-comment-editor__submit{min-height:32px;padding:4px 14px;border:0;border-radius:var(--crm-radius-sm);background:var(--crm-link, var(--crm-brand));color:#fff;font-size:12px;font-weight:600;cursor:pointer}
.crm-ticket-comment-editor__submit:hover{background:var(--crm-brand-hover)}
.crm-ticket-comment-editor__submit:disabled{opacity:.6;cursor:not-allowed}
.crm-ticket-comment-editor__mention-menu{
    position:absolute;left:10px;right:10px;bottom:calc(100% + 4px);z-index:20;display:grid;gap:2px;padding:4px;
    border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);background:var(--crm-surface);box-shadow:0 8px 24px rgba(9,30,66,.12)
}
.crm-mention-option{display:flex;align-items:center;gap:8px;width:100%;padding:6px 8px;border:0;border-radius:var(--crm-radius-sm);background:transparent;text-align:left;cursor:pointer}
.crm-mention-option:hover,.crm-mention-option:focus{background:var(--crm-surface-sunken);outline:none}
.crm-mention-option__avatar{width:24px;height:24px;border-radius:50%;background:var(--crm-brand-soft);color:var(--crm-brand);font-size:10px;font-weight:700;display:grid;place-items:center;flex:0 0 24px}
.crm-mention-option__name{font-size:12px;font-weight:500;color:var(--crm-text)}
.crm-mention-chip{display:inline;padding:1px 4px;border-radius:4px;background:var(--crm-brand-soft);color:var(--crm-brand);font-weight:600}

.crm-lead-ticket__timeline{padding:0}
.crm-lead-ticket__timeline-item{display:flex;gap:10px;padding:10px 0;border-bottom:1px solid var(--crm-surface-sunken)}
.crm-lead-ticket__timeline-item:last-child{border-bottom:0;padding-bottom:0}
.crm-lead-ticket__timeline-icon{width:28px;height:28px;border-radius:var(--crm-radius-sm);background:var(--crm-brand-soft);color:var(--crm-brand);display:grid;place-items:center;flex:0 0 28px}
.crm-lead-ticket__timeline-title{font-size:12px;font-weight:600;color:var(--crm-text);text-transform:capitalize}
.crm-lead-ticket__timeline-body p{margin:2px 0;font-size:13px;color:var(--crm-text-muted);line-height:1.4}
.crm-lead-ticket__timeline-body small{font-size:11px;color:var(--crm-text-muted)}

.crm-lead-drawer{width:min(540px,96vw)!important;border-left:1px solid var(--crm-border);box-shadow:-12px 0 32px rgba(9,30,66,.14)}
.crm-lead-drawer__header{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;padding:14px 16px;border-bottom:1px solid var(--crm-border);background:var(--crm-surface)}
.crm-lead-drawer__heading{min-width:0}
.crm-lead-drawer__eyebrow{font-size:16px;line-height:1.3;font-weight:600;color:var(--crm-text);letter-spacing:-.01em;text-transform:none}
.crm-lead-drawer__subtitle{margin-top:2px;color:var(--crm-text-muted);font-size:12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.crm-lead-drawer__close{width:32px;height:32px;padding:0;border:0;border-radius:var(--crm-radius-sm);background:transparent;color:var(--crm-text-muted);display:grid;place-items:center;cursor:pointer;flex-shrink:0}
.crm-lead-drawer__close:hover{background:var(--crm-surface-sunken);color:var(--crm-text)}
.crm-lead-drawer__body{padding:0;background:var(--crm-surface-sunken);overflow-y:auto}

.crm-lead-panel{padding:0}
.crm-lead-panel__header{padding:16px;background:var(--crm-surface);border-bottom:1px solid var(--crm-border)}
.crm-lead-panel__identity{display:flex;gap:12px;align-items:flex-start}
.crm-lead-avatar--panel{width:40px;height:40px;flex:0 0 40px;font-size:12px;background:var(--crm-surface-sunken);color:var(--crm-text-muted)}
.crm-lead-panel__ref{font-size:11px;font-weight:600;color:var(--crm-text-muted);text-transform:uppercase;letter-spacing:.04em}
.crm-lead-panel__title{margin:2px 0 8px;font-size:22px;line-height:1.2;font-weight:500;color:var(--crm-text);letter-spacing:-.02em}
.crm-lead-panel__contact{display:flex;flex-wrap:wrap;gap:6px}
.crm-lead-panel__contact-chip{display:inline-flex;align-items:center;gap:5px;padding:2px 8px;border-radius:var(--crm-radius-sm);background:var(--crm-surface-sunken);color:var(--crm-text-muted);font-size:12px;text-decoration:none;max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.crm-lead-panel__contact-chip:hover{background:var(--crm-surface-sunken);color:var(--crm-text)}
.crm-lead-panel__controls{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:12px}
.crm-lead-panel__controls .crm-status-pill,.crm-lead-panel__controls .crm-inline-trigger{min-height:22px;line-height:22px}
.crm-lead-panel__controls .crm-category-badge{margin-top:0}

.crm-lead-panel__alert{display:flex;gap:10px;align-items:flex-start;margin:0;padding:10px 16px;background:#FFEBE6;color:#BF2600;font-size:12px;border-bottom:1px solid #FFBDAD}
.crm-lead-panel__alert strong{display:block;margin-bottom:2px;font-weight:600}
.crm-lead-panel__alert span{color:#DE350B}

.crm-lead-panel__toolbar{display:flex;flex-wrap:wrap;align-items:center;gap:4px;padding:10px 16px;background:var(--crm-surface);border-bottom:1px solid var(--crm-border)}
.crm-lead-panel__tool,.crm-lead-panel__tool-form button{
    display:inline-flex;align-items:center;gap:6px;min-height:32px;padding:4px 12px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);
    background:var(--crm-surface);color:var(--crm-text-muted);font-size:12px;font-weight:500;text-decoration:none;cursor:pointer;transition:background .1s ease,border-color .1s ease;
}
.crm-lead-panel__tool:hover{background:var(--crm-surface-sunken);color:var(--crm-text);border-color:var(--crm-border-strong)}
.crm-lead-panel__tool--primary{background:var(--crm-link, var(--crm-brand));border-color:var(--crm-link, var(--crm-brand));color:#fff}
.crm-lead-panel__tool--primary:hover{background:var(--crm-brand-hover);border-color:var(--crm-brand-hover);color:#fff}
.crm-lead-panel__tool--success{background:#E3FCEF;border-color:#36B37E;color:#006644}
.crm-lead-panel__tool-form{margin:0;padding:0;border:0;background:transparent}

.crm-lead-panel__properties{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:0;margin:0;padding:12px 16px;background:var(--crm-surface);border-bottom:1px solid var(--crm-border)}
.crm-lead-panel__property{display:grid;gap:2px;padding:8px 10px;border:1px solid var(--crm-surface-sunken);border-radius:var(--crm-radius-sm);background:var(--crm-surface-sunken)}
.crm-lead-panel__property--wide{grid-column:1/-1}
.crm-lead-panel__property dt{margin:0;font-size:11px;font-weight:600;color:var(--crm-text-muted);text-transform:uppercase;letter-spacing:.04em}
.crm-lead-panel__property dd{margin:0;font-size:13px;font-weight:500;color:var(--crm-text);line-height:1.4;word-break:break-word}
.crm-lead-panel__property dd a{color:var(--crm-link, var(--crm-brand));text-decoration:none}
.crm-lead-panel__property dd a:hover{text-decoration:underline}

.crm-lead-panel__section{margin:12px 16px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);background:var(--crm-surface);overflow:hidden}
.crm-lead-panel__section-head{display:flex;align-items:center;justify-content:space-between;gap:8px;padding:10px 12px;border-bottom:1px solid var(--crm-surface-sunken);background:var(--crm-surface-sunken)}
.crm-lead-panel__section-head h3{display:flex;align-items:center;gap:6px;margin:0;font-size:13px;font-weight:600;color:var(--crm-text)}
.crm-lead-panel__section-meta{font-size:11px;font-weight:500;color:var(--crm-text-muted)}
.crm-lead-panel__section-body{padding:0 12px 12px}
.crm-lead-panel__note{padding:10px 0;border-bottom:1px solid var(--crm-surface-sunken)}
.crm-lead-panel__note:last-of-type{border-bottom:0}
.crm-lead-panel__note-head{display:flex;justify-content:space-between;gap:8px;margin-bottom:4px}
.crm-lead-panel__note-head strong{font-size:12px;font-weight:600;color:var(--crm-text)}
.crm-lead-panel__note-head time{font-size:11px;color:var(--crm-text-muted)}
.crm-lead-panel__note p{margin:0;font-size:13px;line-height:1.45;color:var(--crm-text-muted)}
.crm-lead-panel__note-form{margin-top:10px;padding-top:10px;border-top:1px solid var(--crm-surface-sunken)}
.crm-lead-panel__note-form textarea{border:2px solid var(--crm-border);border-radius:var(--crm-radius-sm);font-size:13px;resize:vertical}
.crm-lead-panel__note-form textarea:focus{border-color:var(--crm-link, var(--crm-brand));box-shadow:none}
.crm-lead-panel__note-submit{margin-top:8px;min-height:32px;padding:4px 12px;border:0;border-radius:var(--crm-radius-sm);background:var(--crm-link, var(--crm-brand));color:var(--crm-surface);font-size:12px;font-weight:500;cursor:pointer}
.crm-lead-panel__note-submit:hover{background:var(--crm-brand-hover)}

.crm-lead-panel__timeline{padding:8px 12px 12px}
.crm-lead-panel__timeline-item{display:flex;gap:10px;padding:8px 0;border-bottom:1px solid var(--crm-surface-sunken)}
.crm-lead-panel__timeline-item:last-child{border-bottom:0;padding-bottom:0}
.crm-lead-panel__timeline-icon{width:28px;height:28px;border-radius:var(--crm-radius-sm);background:var(--crm-brand-soft);color:var(--crm-brand);display:grid;place-items:center;flex:0 0 28px}
.crm-lead-panel__timeline-title{font-size:12px;font-weight:600;color:var(--crm-text);text-transform:capitalize}
.crm-lead-panel__timeline-body p{margin:2px 0;font-size:13px;color:var(--crm-text-muted);line-height:1.4}
.crm-lead-panel__timeline-body small{font-size:11px;color:var(--crm-text-muted)}
.crm-lead-panel__empty{margin:8px 0;color:var(--crm-text-muted);font-size:13px}

.crm-lead-panel .crm-status-pill,.crm-lead-panel .crm-inline-trigger{
    min-height:20px;padding:0 6px;border-radius:var(--crm-radius-sm);border:none;font-size:11px;font-weight:600;
    box-shadow:none;text-transform:capitalize;
}
.crm-lead-panel-loading{display:grid;place-items:center;gap:10px;padding:48px 24px;color:var(--crm-text-muted);font-size:13px}
.crm-lead-panel-loading__spinner{width:24px;height:24px;border:2px solid var(--crm-border);border-top-color:var(--crm-brand);border-radius:50%;animation:crmLeadSpin .8s linear infinite}
@keyframes crmLeadSpin{to{transform:rotate(360deg)}}

.crm-lead-panel--edit{background:var(--crm-surface)}
.crm-lead-panel__header--edit{padding:16px 16px 12px;border-bottom:1px solid var(--crm-border)}
.crm-lead-panel__edit-subtitle{margin:4px 0 0;font-size:12px;color:var(--crm-text-muted)}
.crm-lead-panel__edit-body{padding:16px}
.crm-lead-panel__edit-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px}
.crm-lead-panel__field{display:grid;gap:6px;min-width:0}
.crm-lead-panel__field--wide{grid-column:1/-1}
.crm-lead-panel__field>span{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:var(--crm-text-muted)}
.crm-lead-panel__field .form-control,
.crm-lead-panel__field .form-select{
    min-height:36px;border:1px solid var(--crm-border);border-radius:var(--crm-radius-sm);
    font-size:13px;color:var(--crm-text);box-shadow:none;
}
.crm-lead-panel__field .form-control:focus,
.crm-lead-panel__field .form-select:focus{border-color:var(--crm-brand);box-shadow:0 0 0 3px var(--crm-brand-soft)}
.crm-lead-panel__field textarea.form-control{min-height:96px;resize:vertical}
.crm-lead-panel__edit-errors{
    margin-top:12px;padding:10px 12px;border:1px solid rgba(220,38,38,.25);border-radius:var(--crm-radius-sm);
    background:rgba(254,242,242,.9);color:#b91c1c;font-size:12px;line-height:1.45;
}
.crm-lead-panel__edit-actions{
    display:flex;justify-content:flex-end;gap:8px;padding:12px 16px 16px;
    border-top:1px solid var(--crm-border);background:var(--crm-surface-sunken);
}
.crm-lead-panel__edit-actions .crm-lead-panel__tool{min-height:36px}

.crm-admission-tags{
    display:flex;flex-wrap:wrap;gap:6px;align-items:center;
}
.crm-admission-tags--compact{gap:4px}
.crm-admission-tag{
    display:inline-flex;align-items:center;gap:5px;max-width:100%;
    padding:4px 9px;border-radius:999px;border:1px solid transparent;
    font-size:11px;font-weight:650;line-height:1.2;white-space:nowrap;
}
.crm-admission-tags--compact .crm-admission-tag{padding:3px 7px;font-size:10px}
.crm-admission-tag iconify-icon{font-size:13px;flex:0 0 auto;opacity:.88}
.crm-admission-tag__label{overflow:hidden;text-overflow:ellipsis}
.crm-admission-tag__value{
    padding:1px 6px;border-radius:999px;background:rgba(255,255,255,.55);
    font-size:10px;font-weight:750;
}
.crm-admission-tag--success{color:#166534;background:#ecfdf3;border-color:#bbf7d0}
.crm-admission-tag--success .crm-admission-tag__value{background:rgba(22,101,52,.12);color:#166534}
.crm-admission-tag--neutral{color:#475569;background:#f8fafc;border-color:#e2e8f0}
.crm-admission-tag--neutral .crm-admission-tag__value{background:#e2e8f0;color:#475569}
.crm-admission-tag--info{color:#1d4ed8;background:#eff6ff;border-color:#bfdbfe}
.crm-admission-tag--warning{color:#b45309;background:#fffbeb;border-color:#fde68a}
.crm-admission-tag--indigo{color:#4338ca;background:#eef2ff;border-color:#c7d2fe}
.crm-admission-tag--purple{color:#7e22ce;background:#faf5ff;border-color:#e9d5ff}
.crm-admission-tag--mini{padding:3px 8px;font-size:10px;gap:4px}
.crm-admission-tag__dot{width:6px;height:6px;border-radius:50%;flex:0 0 auto}
.crm-admission-tag__dot--done{background:#16a34a}
.crm-admission-tag__dot--pending{background:#cbd5e1}
.crm-board-card__tags .crm-admission-tags{width:100%}

.crm-import-summary{
    margin:16px 20px 0;padding:14px 16px;border:1px solid var(--crm-border);border-radius:14px;
    background:linear-gradient(180deg,#fff,#fafbff);
}
.crm-import-summary__head{
    display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px;
}
.crm-import-summary__title{
    display:inline-flex;align-items:center;gap:7px;font-size:13px;font-weight:750;color:var(--crm-text);
}
.crm-import-summary__title iconify-icon{color:#6130cc;font-size:16px}
.crm-import-summary__file{
    font-size:11px;color:var(--crm-text-muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:52%;
}
.crm-import-summary__strip{
    display:flex;flex-wrap:wrap;align-items:center;gap:8px;
}
.crm-field-chip{
    display:inline-flex;align-items:center;gap:6px;max-width:100%;
    padding:4px 10px;border-radius:999px;border:1px solid transparent;
    font-size:11px;font-weight:650;line-height:1.2;
}
.crm-field-chip__key{
    opacity:.72;font-size:10px;font-weight:700;letter-spacing:.02em;text-transform:uppercase;
}
.crm-field-chip__val{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.crm-field-chip--value-only .crm-field-chip__val{font-size:11px;font-weight:650;text-transform:none}
.crm-field-chip--info{color:#1d4ed8;background:#eff6ff;border-color:#bfdbfe}
.crm-field-chip--indigo{color:#4338ca;background:#eef2ff;border-color:#c7d2fe}
.crm-field-chip--warning{color:#b45309;background:#fffbeb;border-color:#fde68a}
.crm-field-chip--success{color:#166534;background:#ecfdf3;border-color:#bbf7d0}
.crm-field-chip--danger{color:#b91c1c;background:#fef2f2;border-color:#fecaca}
.crm-field-chip--purple{color:#7e22ce;background:#faf5ff;border-color:#e9d5ff}
.crm-field-chip--neutral{color:#475569;background:#f8fafc;border-color:#e2e8f0}
.crm-import-checklist{
    display:inline-flex;align-items:center;gap:6px;padding:3px;border-radius:999px;
    background:#fff;border:1px solid var(--crm-border);
}
.crm-import-check{
    display:inline-flex;align-items:center;gap:4px;padding:4px 8px;border-radius:999px;
    font-size:10px;font-weight:750;letter-spacing:.02em;
}
.crm-import-check iconify-icon{font-size:14px}
.crm-import-check--done{color:#166534;background:#ecfdf3}
.crm-import-check--pending{color:#64748b;background:#f8fafc}
.crm-import-summary__details{margin-top:12px;border-top:1px dashed var(--crm-border);padding-top:10px}
.crm-import-summary__details summary{
    display:flex;align-items:center;justify-content:space-between;gap:8px;cursor:pointer;
    list-style:none;font-size:12px;font-weight:650;color:#6130cc;
}
.crm-import-summary__details summary::-webkit-details-marker{display:none}
.crm-import-summary__details[open] summary iconify-icon{transform:rotate(180deg)}
.crm-import-summary__details summary iconify-icon{transition:transform .18s ease;font-size:16px}
.crm-import-summary__details-body{padding-top:12px}
.crm-import-summary__group{margin-top:12px}
.crm-import-summary__group:first-child{margin-top:0}
.crm-import-summary__group h4{
    margin:0 0 8px;font-size:11px;font-weight:700;color:var(--crm-text-muted);
    letter-spacing:.04em;text-transform:uppercase;
}
.crm-import-summary__grid{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(min(180px,100%),1fr));gap:8px;margin:0;
}
.crm-import-summary__field{
    padding:8px 10px;border:1px solid var(--crm-border);border-radius:10px;background:#fff;
}
.crm-import-summary__field dt{
    margin:0 0 4px;font-size:10px;font-weight:650;color:var(--crm-text-muted);
}
.crm-import-summary__field dd{margin:0}
.crm-lead-ticket__import-chips{display:flex;flex-wrap:wrap;gap:6px}
.crm-lead-ticket__property--stack dd{margin-top:4px}
.crm-lead-ticket__block--collapsible{border:0;padding:0 20px 16px}
.crm-lead-ticket__block--collapsible summary{list-style:none;cursor:pointer}
.crm-lead-ticket__block--collapsible summary::-webkit-details-marker{display:none}
.crm-lead-ticket__block-head--toggle{
    display:flex;align-items:center;justify-content:space-between;gap:10px;
    padding:12px 0;border-top:1px solid var(--crm-border);
}
.crm-lead-ticket__block--collapsible[open] .crm-lead-ticket__block-head--toggle{margin-bottom:8px}
.crm-lead-ticket--create .crm-lead-ticket__layout--create{
    display:grid;grid-template-columns:minmax(0,1fr) minmax(240px,320px);gap:0;
}
.crm-lead-ticket--create .crm-lead-ticket__sidebar{
    padding:16px 18px;border-left:1px solid var(--crm-border);background:var(--crm-surface-sunken);
}
.crm-lead-ticket--create .crm-lead-panel__field{margin-bottom:12px}
.crm-lead-ticket--create .crm-lead-panel__field span{
    display:block;margin-bottom:5px;font-size:11px;font-weight:650;color:var(--crm-text-muted);
}

.crm-lead-ticket--form{background:var(--crm-surface-sunken)}
.crm-lead-ticket__form{margin:0}
.crm-lead-ticket__form-hint{margin:0;font-size:12px;color:var(--crm-text-muted);line-height:1.45}
.crm-lead-ticket__controls--form{margin-top:12px}
.crm-lead-ticket__toolbar--form{border-top:1px solid var(--crm-border)}
.crm-lead-form-block .crm-lead-ticket__block-title{margin-bottom:12px}
.crm-lead-form-grid{
    display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 14px;
}
.crm-lead-form-field{display:grid;gap:5px;min-width:0}
.crm-lead-form-field--wide{grid-column:1/-1}
.crm-lead-form-field__label{
    font-size:10px;font-weight:700;color:var(--crm-text-muted);
    text-transform:uppercase;letter-spacing:.04em;
}
.crm-lead-form-field__input{
    min-height:38px;border:1px solid var(--crm-border);border-radius:10px;
    background:#fff;font-size:13px;color:var(--crm-text);
    box-shadow:inset 0 1px 0 rgba(255,255,255,.8);
}
.crm-lead-form-field__input:focus{
    border-color:var(--crm-brand);box-shadow:0 0 0 3px var(--crm-brand-soft);
}
.crm-lead-form-field textarea.crm-lead-form-field__input{min-height:96px;resize:vertical}

.crm-form-tag-select{
    position:relative;display:inline-flex;max-width:100%;vertical-align:middle;
}
.crm-form-tag-select__native{
    position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;z-index:2;
    appearance:none;border:0;background:transparent;
}
.crm-form-tag-select__face{
    display:inline-flex;align-items:center;gap:5px;min-height:28px;padding:0 10px;
    border-radius:999px;border:1px solid var(--crm-tone-border);background:var(--crm-tone-bg);color:var(--crm-tone-text);
    font-size:12px;font-weight:650;line-height:1;pointer-events:none;max-width:100%;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.55);
}
.crm-form-tag-select__icon,.crm-form-tag-select__chevron{font-size:14px;flex-shrink:0}
.crm-form-tag-select__label{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:130px}
.crm-form-tag-select--owner .crm-form-tag-select__label{max-width:150px}
.crm-form-tag-select.is-open .crm-form-tag-select__face,
.crm-form-tag-select:focus-within .crm-form-tag-select__face{
    border-color:var(--crm-tone-text);box-shadow:0 0 0 3px var(--crm-tone-ring), inset 0 1px 0 rgba(255,255,255,.55);
}
.crm-form-tag-select[data-tone="neutral"]{--crm-tone-bg:#f1f5f9;--crm-tone-border:#cbd5e1;--crm-tone-text:#475569;--crm-tone-ring:rgba(100,116,139,.22)}
.crm-form-tag-select[data-tone="success"]{--crm-tone-bg:#ecfdf5;--crm-tone-border:#86efac;--crm-tone-text:#15803d;--crm-tone-ring:rgba(21,128,61,.2)}
.crm-form-tag-select[data-tone="info"]{--crm-tone-bg:#eff6ff;--crm-tone-border:#93c5fd;--crm-tone-text:#1d4ed8;--crm-tone-ring:rgba(29,78,216,.2)}
.crm-form-tag-select[data-tone="warning"]{--crm-tone-bg:#fffbeb;--crm-tone-border:#fcd34d;--crm-tone-text:#b45309;--crm-tone-ring:rgba(180,83,9,.2)}
.crm-form-tag-select[data-tone="caution"]{--crm-tone-bg:#fff7ed;--crm-tone-border:#fdba74;--crm-tone-text:#c2410c;--crm-tone-ring:rgba(194,65,12,.2)}
.crm-form-tag-select[data-tone="danger"]{--crm-tone-bg:#fef2f2;--crm-tone-border:#fca5a5;--crm-tone-text:#b91c1c;--crm-tone-ring:rgba(185,28,28,.2)}
.crm-form-tag-select[data-tone="indigo"]{--crm-tone-bg:#eef2ff;--crm-tone-border:#a5b4fc;--crm-tone-text:#4338ca;--crm-tone-ring:rgba(67,56,202,.2)}
.crm-lead-ticket__property .crm-form-tag-select{width:100%}
.crm-lead-ticket__property .crm-form-tag-select__face{width:100%;justify-content:flex-start}

@media(max-width:480px){
    .crm-lead-form-grid{grid-template-columns:1fr}
    .crm-lead-panel__edit-grid{grid-template-columns:1fr}
}

@media(max-width:1199px){
    #crm-leads-page .crm-lead-finder__source-grid{grid-template-columns:repeat(3,minmax(0,1fr))}
    #crm-leads-page .crm-filter-workspace__advanced-grid{grid-template-columns:repeat(2,minmax(130px,1fr))}
    #crm-leads-page .crm-page-header{align-items:flex-start;flex-direction:column}
    #crm-leads-page .crm-page-header>div:last-child{width:100%}
}
@media(max-width:900px){
    .crm-lead-ticket__layout{grid-template-columns:1fr}
    .crm-lead-ticket__main{border-right:0;border-bottom:1px solid var(--crm-border)}
    .crm-lead-ticket__sidebar{position:static}
}
@media(max-width:767px){
    #crm-leads-page{padding:12px}
    #crm-leads-page .crm-smart-search__suggestions{grid-template-columns:1fr}
    #crm-leads-page .crm-smart-search__go span,
    #crm-leads-page .crm-ai-search__go span{display:none}
    #crm-leads-page .crm-smart-search__go,
    #crm-leads-page .crm-ai-search__go{padding:0;width:36px;height:36px;min-height:36px}
    #crm-leads-page .crm-smart-view--more{margin-left:0}
    #crm-leads-page .crm-lead-finder__source-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
    #crm-leads-page .crm-lead-finder__quick-pills{gap:6px}
    #crm-leads-page .crm-quick-pill{padding:6px 11px;font-size:11px}
    #crm-leads-page .crm-lead-finder__refine{grid-template-columns:1fr 1fr}
    #crm-leads-page .crm-filter-workspace__advanced-grid{grid-template-columns:1fr 1fr}
    #crm-leads-page .crm-leads-toolbar{flex-direction:column;align-items:stretch}
    #crm-leads-page .crm-workflow-board{grid-auto-columns:minmax(260px,88vw)}
    #crm-leads-page .crm-leads-table__head{display:none}
    #crm-leads-page .crm-list-row{grid-template-columns:28px 22px 1fr 24px;gap:8px;padding:12px}
    #crm-leads-page .crm-list-row__select{grid-column:1;grid-row:1 / span 2;align-self:center}
    #crm-leads-page .crm-list-row__handle{grid-column:2;grid-row:1 / span 2;align-self:center;opacity:1}
    #crm-leads-page .crm-list-row__identity{grid-column:3;grid-row:1}
    #crm-leads-page .crm-list-row__field--status,
    #crm-leads-page .crm-list-row__field--assignee{grid-column:3;display:inline-flex;margin-top:6px}
    #crm-leads-page .crm-list-row__field--followup,
    #crm-leads-page .crm-list-row__field--date{display:none}
    #crm-leads-page .crm-list-row__actions{grid-column:4;grid-row:1 / span 2;align-self:center}
    #crm-leads-page .crm-list-row__action-group{opacity:1}
    #crm-leads-page .crm-leads-pagination{flex-direction:column;align-items:stretch;gap:12px}
    #crm-leads-page .crm-leads-pagination__meta{flex-direction:column;align-items:flex-start}
    #crm-leads-page .crm-leads-pagination__nav{justify-content:center}
    #crm-leads-page .crm-page-btn span{display:none}
    #crm-leads-page .crm-page-btn:not(.crm-page-btn--icon){min-width:34px;padding:0}
}
@media(max-width:480px){
    #crm-leads-page .crm-lead-finder__refine{grid-template-columns:1fr}
    #crm-leads-page .crm-filter-workspace__advanced-grid{grid-template-columns:1fr}
    #crm-leads-page .crm-metrics-strip__items{width:100%}
}
@media(max-width:575px){#crm-leads-page .crm-workflow-board{grid-auto-columns:minmax(300px,88vw)}}


#crm-leads-page .crm-list-status-drop--tone-info{background:#EFF6FF;color:#1D4ED8;border-color:#2563EB}
#crm-leads-page .crm-list-status-drop--tone-success{background:#F0FDF4;color:#15803D;border-color:#16A34A}
#crm-leads-page .crm-list-status-drop--tone-warning{background:#FFFBEB;color:#B45309;border-color:#F59E0B}
#crm-leads-page .crm-list-status-drop--tone-indigo{background:#F5F3FF;color:#6D28D9;border-color:#8B5CF6}
#crm-leads-page .crm-list-status-drop--tone-danger{background:#FEF2F2;color:#B91C1C;border-color:#DC2626}
#crm-leads-page .crm-list-status-drop--tone-neutral{background:#F8FAFC;color:#475569;border-color:#94A3B8}
#crm-leads-page .crm-list-status-drop--tone-caution{background:#F7F3F0;color:#8B5E3C;border-color:#8B5E3C}
#crm-leads-page .crm-list-status-drop--custom{
    background:var(--crm-tone-bg);color:var(--crm-tone-text);border-color:var(--crm-tone-border);
}

.crm-status-pill--custom{
    background:var(--crm-tone-bg)!important;color:var(--crm-tone-text)!important;border-color:var(--crm-tone-border)!important;
}
.crm-inline-control.is-custom-tone .crm-inline-trigger{
    background:var(--crm-tone-bg);border-color:var(--crm-tone-border);color:var(--crm-tone-text);
}



</style>
