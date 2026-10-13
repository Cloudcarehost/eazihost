<form method="post" action="domainchecker.php" id="frmDomainHomepage" class="cch-home-hero">
    <div class="cch-home-hero-art cch-home-hero-art-left" aria-hidden="true">
        <svg viewBox="0 0 220 220" width="220" height="220">
            <circle cx="110" cy="110" r="78" fill="#dbeafe" stroke="#93c5fd" stroke-width="8"/>
            <ellipse cx="110" cy="110" rx="34" ry="78" fill="none" stroke="#60a5fa" stroke-width="4"/>
            <path d="M40 110h140M52 78h116M52 142h116" fill="none" stroke="#60a5fa" stroke-width="4" stroke-linecap="round"/>
            <circle cx="110" cy="110" r="78" fill="none" stroke="#3b82f6" stroke-width="6"/>
        </svg>
        <span class="cch-www">WWW.</span>
    </div>
    <div class="cch-home-hero-art cch-home-hero-art-right" aria-hidden="true">
        <svg viewBox="0 0 260 180" width="260" height="180">
            <rect x="18" y="28" width="70" height="130" rx="10" fill="#dbeafe" stroke="#60a5fa" stroke-width="4"/>
            <rect x="98" y="8" width="70" height="150" rx="10" fill="#bfdbfe" stroke="#3b82f6" stroke-width="4"/>
            <rect x="178" y="40" width="64" height="118" rx="10" fill="#dbeafe" stroke="#60a5fa" stroke-width="4"/>
            <g fill="#3b82f6">
                <circle cx="36" cy="52" r="4"/><circle cx="50" cy="52" r="4"/><circle cx="64" cy="52" r="4"/>
                <circle cx="116" cy="32" r="4"/><circle cx="130" cy="32" r="4"/><circle cx="144" cy="32" r="4"/>
                <circle cx="196" cy="64" r="4"/><circle cx="210" cy="64" r="4"/><circle cx="224" cy="64" r="4"/>
            </g>
            <g stroke="#93c5fd" stroke-width="4" stroke-linecap="round">
                <path d="M32 78h42M32 98h42M32 118h42"/>
                <path d="M112 58h42M112 78h42M112 98h42M112 118h42"/>
                <path d="M192 90h36M192 110h36M192 130h36"/>
            </g>
        </svg>
    </div>
    <div class="cch-home-hero-inner">
        <h2 class="text-center">{lang key="secureYourDomainShort"}</h2>
        <p class="cch-home-lead">Find your perfect domain name and get online with CloudCareHost.</p>
        <div class="cch-search-card">
            <input type="hidden" name="transfer" />
            <div class="cch-search-row">
                {if $showAdvancedSearchOptions}
                    <textarea name="message"
                              id="message"
                              class="cch-search-field"
                              title="{lang key='domainSearch.domainOrAiPrompt'}"
                              data-placement="left"
                              data-trigger="manual"
                              placeholder="{lang key='domainSearch.domainOrAiInstruction'}"></textarea>
                {else}
                    <input type="text" class="form-control cch-search-field" name="domain" placeholder="{lang key="exampledomain"}" autocapitalize="none">
                {/if}
                <div class="cch-search-actions">
                    {if $registerdomainenabled}
                        <button type="submit" class="btn btn-primary{$captcha->getButtonClass($captchaForm)}" id="btnDomainSearch">
                            {lang key="search"}{if $showAdvancedSearchOptions} <i class="fa-regular fa-sparkles"></i>{/if}
                        </button>
                    {/if}
                    {if $transferdomainenabled}
                        <button type="submit" id="btnTransfer" data-domain-action="transfer" class="btn btn-outline-primary{$captcha->getButtonClass($captchaForm)}">
                            <i class="fas fa-right-left"></i> {lang key="domainstransfer"}
                        </button>
                    {/if}
                </div>
            </div>
            {if $showAdvancedSearchOptions}
                <div class="cch-search-filters">
                    <select name="tlds[]" class="multiselect multiselect-filter" multiple="multiple" data-placeholder="{lang key='domainSearch.tlds'}" data-min-selection="1">
                        {foreach $tlds as $tld}
                            <option{if in_array($tld, $selectedTlds)} selected {if count($selectedTlds) <= 1}disabled="disabled"{/if}{/if} value="{$tld}">{$tld}</option>
                        {/foreach}
                    </select>
                    <select name="maxLength" class="multiselect" data-placeholder="{lang key='domainSearch.maxLength'}">
                        {foreach $searchLengths as $len}
                            <option value="{$len}" {if $maxLength === $len}selected{/if}>{$len}</option>
                        {/foreach}
                    </select>
                    <label class="cch-safe-search">
                        <input type="checkbox" class="no-icheck" name="filter" {if $safeSearchSelected}checked{/if}>
                        {lang key="domainSearch.safeSearch"}
                    </label>
                </div>
            {/if}
            {include file="$template/includes/captcha.tpl"}
            <div class="cch-tld-row">
                {if $featuredTlds}
                    <ul class="tld-logos">
                        {foreach $featuredTlds as $num => $tldinfo}
                            {if $num < 3}
                                <li>
                                    <img src="{$BASE_PATH_IMG}/tld_logos/{$tldinfo.tldNoDots}.png" alt="{$tldinfo.tld}">
                                    {if is_object($tldinfo.register)}
                                        {$tldinfo.register->toFull()}
                                    {else}
                                        {lang key="domainregnotavailable"}
                                    {/if}
                                </li>
                            {/if}
                        {/foreach}
                    </ul>
                {/if}
                <a href="{routePath('domain-pricing')}" class="cch-view-pricing">{lang key='viewAllPricing'} <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</form>

{if $showAdvancedSearchOptions}
<script>
    $(document).ready(function() {
        jQuery('#frmDomainHomepage .multiselect').each(function () {
            const enableFiltering = $(this).hasClass('multiselect-filter');
            const minSelection = jQuery(this).data('min-selection');
            $(this).multiselect({
                onChange: function (element) {
                    const closestSelect = element.closest('select');
                    const selectedOptions = closestSelect.find('option:selected');
                    if (minSelection === undefined) {
                        return;
                    }
                    const atMinOptions = selectedOptions.length <= minSelection;
                    const targetOptions = atMinOptions ? selectedOptions : closestSelect.find('option');
                    targetOptions.each(function () {
                        const inputElement = jQuery('input[value="' + jQuery(this).val() + '"]');
                        inputElement.prop('disabled', atMinOptions ? 'disabled' : false);
                    });
                },
                buttonText: function(options, select) {
                    return select.data('placeholder');
                },
                maxHeight: 200,
                includeFilterClearBtn: false,
                enableCaseInsensitiveFiltering: enableFiltering,
            });
        })
    });
</script>
{/if}
