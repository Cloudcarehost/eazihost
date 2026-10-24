<script type="text/x-template" id="t-mg-one-page-domain-renew-{$elementId|strtolower}"
        :component_id="component_id"
        :component_namespace="component_namespace"
        :component_index="component_index"
>
    <div v-if="isVisible" class="section m-t-1x" :class="[{ 'section--full-width': !showNumber}]">
        <div v-if="hasDomains()">
            {* START*}
            <div class="search-group">
                <div class="search-field">
                    <i class="search-field-icon lm lm-search"></i>
                    <form autocomplete="off">
                        <input type="text" id="table-search" class="form-control" placeholder="{$MGLANG->absoluteT('Search')}"  v-model="searchedWord">
                    </form>
                </div>
            </div>
            <div class="box box-domain-renewals panel">
                <ul class="domain-renewals-list list-group">
                    <li class="list-group-item" v-for="(domain, index) in renewDomains">
                        <div class="content">
                            <i class="lm lm-globe-alt"></i>
                            <span class="domain" v-html="domain.domain"></span>
                            <span class="label label-primary" v-if="domain.beforeRenewLimitDays && domain.daysUntilExpiry > domain.beforeRenewLimitDays" v-html="getTransletedExpireStatus('maximum_advance', domain.beforeRenewLimitDays)"></span>
                            <span class="label label-success" v-else-if="domain.daysUntilExpiry > 0" v-html="getTransletedExpireStatus('expire_in', domain.daysUntilExpiry)"></span>
                            <span class="label label-warning" v-else-if="domain.daysUntilExpiry < 0 && !domain.pastGracePeriod" v-html="getTransletedExpireStatus('expired_ago', domain.daysUntilExpiry)"></span>
                            <span class="label label-danger" v-else v-html="getTransletedExpireStatus('has_been_expired', domain.daysUntilExpiry)"></span>
                        </div>
                        <div class="actions" v-if="(domain.eligibleForRenewal || domain.pastGracePeriod || domain.inGracePeriod || domain.inRedemptionGracePeriod) && Object.keys(domain.renewalOptions).length && !((domain.pastGracePeriod || domain.pastRedemptionGracePeriod) && orderSettings.DisableDomainGraceAndRedemptionFees)">
                            <div  class="dropdown is-left" data-dropdown-select>
                                <div class="dropdown-toggle" data-toggle="dropdown" href="#" aria-expanded="true">
                                    <input name="renewDomainCycle" id="renewDomainCycle" type="hidden" data-dropdown-select-value :value="getFeeOptionText(domain)">
                                    <div class="dropdown__selected-option">
                                        <span data-dropdown-select-value-view v-html="getFeeOptionText(domain)"></span>
                                        <b class="ls ls-caret"></b>
                                    </div>
                                </div>
                                <div class="dropdown-menu dropdown-menu-search dropdown-menu-domain-renew ps">
                                    <div class="dropdown-menu-items" data-dropdown-select-list>
                                        <div
                                                v-for="option in domain.renewalOptions"
                                                class="dropdown-menu-item"
                                                @click="selectRenewalOption(option, domain.renewalOptions, domain)"
                                                :data-value="option.rawPeriod"
                                                :class="
                                            { 'active': domain.selectedRenewal == option.rawPeriod || (!domain.selectedRenewal && option.friendlyPricePeriod == domain.renewalOptions[Object.keys(domain.renewalOptions)[0]].friendlyPricePeriod) }"
                                        >
                                            <a class="" href="javascript:void(0)" v-html="getFeeOptionItemText(option, domain)"></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="btn-group" v-if="selectedDomains.hasOwnProperty(domain.id)">
                                <button class="btn btn-sm btn-primary"  @click="renewDomain(domain.id)">
                                    {$MGLANG->absoluteT('LagomOrderForm','domain','renew','selected')}
                                </button>
                                <button type="button" class="btn btn-sm btn-primary btn-icon" v-on:click="removeDomain(domain.id)"><i class="ls ls-close"></i></button>
                            </div>
                            <button v-else type="button" class="btn btn-primary-faded btn-sm has-loader" :class="[{ 'is-loading' : loader && domain.id == loaderId}, { 'invisible' : domain.beforeRenewLimitDays && domain.daysUntilExpiry > domain.beforeRenewLimitDays}]" :domain-target-id="domain.id" @click="renewDomain(domain.id)" >
                                <span class="btn-text">{$MGLANG->absoluteT('LagomOrderForm','domain','renew','add')}</span>
                                <div class="btn-loader" v-if="loader && domain.id == loaderId">
                                    <div class="spinner spinner-sm">
                                        <div class="rect1"></div>
                                        <div class="rect2"></div>
                                        <div class="rect3"></div>
                                        <div class="rect4"></div>
                                        <div class="rect5"></div>
                                    </div>
                                </div>
                            </button>
                        </div>
                    </li>
                    <div class="load-more" v-if="visibleDomains <= domains.length && visibleDomains <= renewDomains.length" @click="loadMoreDomains()">
                        <i class=" ls ls-refresh"></i>
                        <span>{$MGLANG->absoluteT('LagomOrderForm','domain','result','loadMore')}</span>
                    </div>
                </ul>
            </div>
            {* END *}
        </div>
        <div v-else class="">
            <div class="section-header">
                <h2 class="section-title">{$MGLANG->absoluteT('domainrenew')}</h2>
            </div>
            <div class="message no-renew-domains" v-if="renewDomains.length == 0">
                <svg width="65" height="64" viewBox="0 0 65 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M34.1769 3.25306C19.1282 1.2237 5.28344 11.7765 3.25383 26.8233C1.22422 41.8702 11.7783 55.7132 26.827 57.7425C41.8757 59.7719 55.7205 49.2191 57.7501 34.1723C59.7797 19.1254 49.2256 5.28242 34.1769 3.25306ZM1.26815 26.5555C3.44566 10.4122 18.2993 -0.909624 34.4447 1.26762C50.5901 3.44487 61.9133 18.2967 59.7358 34.4401C57.5582 50.5834 42.7046 61.9052 26.5592 59.728C10.4138 57.5507 -0.909372 42.6989 1.26815 26.5555Z" fill="#17191C"/>
                    <path d="M44.5009 5.4614L35.4954 8.18193L35.0202 11.7056L33.674 14.0867L28.5044 14.4146L26.0835 17.1633L32.1241 17.978L36.8863 20.6704L39.9066 21.0778L41.0773 23.7983L39.4314 24.6014L32.384 23.651L29.4995 22.2369L25.4725 21.6937L23.555 24.5103L21.6375 27.327L24.3862 29.7478L26.1282 32.0329L29.8837 34.5896L28.3338 38.4808L28.7974 42.6437L30.6073 44.4254L32.4171 46.2071L35.1377 45.0364L35.4772 42.5195L39.0406 38.8998L41.2296 34.0696L43.0113 32.2598L45.2964 30.5178L43.6902 27.226L46.7105 27.6333L49.499 25.9592L50.1304 23.439L51.1449 25.1562L53.526 26.5024L54.7646 28.7196L54.4931 30.7331L56.3708 32.0114L58.3843 32.283" stroke="#17191C" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M25.4605 2.59334L28.2771 4.51083L27.8019 8.0345L22.061 8.79784L18.2657 10.3361L14.1989 13.8879L12.2814 16.7046L10.0924 21.5347L8.24278 23.8479L5.76561 19.4135L3.56234 23.388L5.68612 27.6034L9.00613 29.5888L10.3805 30.7992L11.4154 34.5266L10.9402 38.0502L12.5464 41.3421L12.2069 43.859L11.7317 47.3827L11.2564 50.9063" stroke="#17191C" stroke-width="2" stroke-linejoin="round"/>
                    <path d="M48.129 33.2707C41.4969 37.0397 36.1204 46.2055 36.1201 53.743C36.2048 58.6322 38.8292 60.9945 40.1308 61.5645L43.7383 63.3094L60.0546 34.0587L56.269 32.2565C55.1787 31.635 52.0242 30.9677 48.129 33.2707Z" fill="#1062FE"/>
                    <path d="M64.0049 41.9295C64.0046 49.4631 58.6309 58.6241 52.0023 62.3911C45.3737 66.1582 40.0004 63.1047 40.0006 55.5711C40.0009 48.0374 45.3746 38.8764 52.0032 35.1094C58.6318 31.3424 64.0051 34.3958 64.0049 41.9295Z" fill="#009AFF"/>
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M57.5556 41.9111L53.9398 47.9239L57.5814 49.9283C58.1395 50.1114 58.1395 51.0951 57.5814 52.0597C56.8837 53.1014 56.0465 53.5647 55.6279 53.1406L52.0026 51.1451L48.3705 57.1849C47.9259 58.0485 47.0371 58.5404 46.4444 58.2506C45.8518 57.9608 45.8519 57.0342 46.4444 56.0888L50.0603 50.0761L46.4187 48.0716C45.8605 47.8885 45.8605 46.9048 46.4187 45.9402C46.9768 44.9756 47.814 44.5124 48.3722 44.8592L51.9975 46.8547L55.6296 40.815C56.0741 39.9514 56.963 39.4595 57.5556 39.7493C58.1481 40.1935 58.1481 41.12 57.5556 41.9111Z" fill="white"/>
                </svg>
                <p class="">{$MGLANG->absoluteT('domainRenewal.noDomains')}</p>
            </div>
        </div>
    </div>
</script>