                    </div>

                    </div>
                    {if !$inShoppingCart && $secondarySidebar->hasChildren()}
                        <div class="d-lg-none sidebar sidebar-secondary">
                            {include file="$template/includes/sidebar.tpl" sidebar=$secondarySidebar}
                        </div>
                    {/if}
                <div class="clearfix"></div>
            </div>
        </div>
    </section>

    {include file="$template/includes/cch-site.tpl"}
    <footer id="footer" class="footer cch-site-footer">
        <div class="cch-chrome">
            <div class="row cch-footer-links">
                <div class="col-6 col-lg">
                    <h3>Hosting Solutions</h3>
                    <ul>
                        <li><a href="{$cchSite}/shared-hosting">Shared Hosting</a></li>
                        <li><a href="{$cchSite}/managed-wordpress-hosting">WordPress Hosting</a></li>
                        <li><a href="{$cchSite}/vps-hosting">VPS Hosting</a></li>
                        <li><a href="{$cchSite}/nodejs-hosting">Node.js Hosting</a></li>
                        <li><a href="{$cchSite}/dedicated-server">Dedicated Server</a></li>
                        <li><a href="{$cchSite}/reseller-hosting">Reseller Hosting</a></li>
                        <li><a href="{$cchSite}/woocommerce-hosting">WooCommerce Hosting</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg">
                    <h3>Services</h3>
                    <ul>
                        <li><a href="{$cchSite}/domains">Domain Names</a></li>
                        <li><a href="{$cchSite}/ssl-certificates">SSL Certificates</a></li>
                        <li><a href="{$cchSite}/website-migration">Website Migration</a></li>
                        <li><a href="{$cchSite}/backups-security">Backups &amp; Security</a></li>
                        <li><a href="{$cchSite}/development">Development</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg">
                    <h3>Company</h3>
                    <ul>
                        <li><a href="{$cchSite}/about-us">About CloudCareHost</a></li>
                        <li><a href="{$cchSite}/contact">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg">
                    <h3>Support</h3>
                    <ul>
                        <li><a href="{$cchSite}/knowledge-base">Knowledge Base</a></li>
                        <li><a href="{$cchSite}/blog">Blogs</a></li>
                    </ul>
                </div>
                <div class="col-12 col-lg">
                    <h3>Get in Touch</h3>
                    <ul class="cch-footer-contact">
                        <li><a href="tel:+918788217891"><i class="fas fa-phone-alt"></i> +91 8788217891</a></li>
                        <li><a href="mailto:support@cloudcarehost.com"><i class="fas fa-envelope"></i> support@cloudcarehost.com</a></li>
                    </ul>
                    <h4>Follow Us</h4>
                    <div class="cch-social">
                        <a href="https://www.facebook.com/share/1AztuATB6S/" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/cloudcarehost" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.linkedin.com/company/cloud-care-host/" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="cch-footer-bar">
            <div class="cch-chrome cch-footer-bar-row">
                <p class="copyright mb-0">&copy; {$date_year} {$companyname}. All Rights Reserved.</p>
                <div class="cch-footer-legal">
                    <a href="{$cchSite}/terms-of-service">Terms of Service</a>
                    <a href="{$cchSite}/privacy-policy">Privacy Policy</a>
                    <a href="{$cchSite}/refund-policy">Refund Policy</a>
                </div>
                <div class="cch-footer-end">
                    <div class="cch-pay" aria-hidden="true">
                        <i class="fab fa-cc-visa"></i>
                        <i class="fab fa-cc-mastercard"></i>
                        <i class="fab fa-cc-amex"></i>
                        <i class="fab fa-cc-paypal"></i>
                    </div>
                    {if $languagechangeenabled && count($locales) > 1 || $currencies}
                        <button type="button" class="btn cch-locale-btn" data-toggle="modal" data-target="#modalChooseLanguage">
                            <div class="d-inline-block align-middle">
                                <div class="iti-flag {if $activeLocale.countryCode === '001'}us{else}{$activeLocale.countryCode|lower}{/if}"></div>
                            </div>
                            {$activeLocale.localisedName}
                            /
                            {$activeCurrency.prefix}
                            {$activeCurrency.code}
                        </button>
                    {/if}
                </div>
            </div>
        </div>
    </footer>

    <div id="fullpage-overlay" class="w-hidden">
        <div class="outer-wrapper">
            <div class="inner-wrapper">
                <img src="{$WEB_ROOT}/assets/img/overlay-spinner.svg" alt="">
                <br>
                <span class="msg"></span>
            </div>
        </div>
    </div>

    <div class="modal system-modal fade" id="modalAjax" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"></h5>
                    <button type="button" class="close" data-dismiss="modal">
                        <span aria-hidden="true">&times;</span>
                        <span class="sr-only">{lang key='close'}</span>
                    </button>
                </div>
                <div class="modal-body">
                    {lang key='loading'}
                </div>
                <div class="modal-footer">
                    <div class="float-left loader">
                        <i class="fas fa-circle-notch fa-spin"></i>
                        {lang key='loading'}
                    </div>
                    <button type="button" class="btn btn-default" data-dismiss="modal">
                        {lang key='close'}
                    </button>
                    <button type="button" class="btn btn-primary modal-submit">
                        {lang key='submit'}
                    </button>
                </div>
            </div>
        </div>
    </div>

    <form method="get" action="{$currentpagelinkback}">
        <div class="modal modal-localisation" id="modalChooseLanguage" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-body">
                        <button type="button" class="close text-light" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>

                        {if $languagechangeenabled && count($locales) > 1}
                            <h5 class="h5 pt-5 pb-3">{lang key='chooselanguage'}</h5>
                            <div class="row item-selector">
                                <input type="hidden" name="language" data-current="{$language}" value="{$language}" />
                                {foreach $locales as $locale}
                                    <div class="col-4">
                                        <a href="#" class="item{if $language == $locale.language} active{/if}" data-value="{$locale.language}">
                                            {$locale.localisedName}
                                        </a>
                                    </div>
                                {/foreach}
                            </div>
                        {/if}
                        {if !$loggedin && $currencies}
                            <p class="h5 pt-5 pb-3">{lang key='choosecurrency'}</p>
                            <div class="row item-selector">
                                <input type="hidden" name="currency" data-current="{$activeCurrency.id}" value="">
                                {foreach $currencies as $selectCurrency}
                                    <div class="col-4">
                                        <a href="#" class="item{if $activeCurrency.id == $selectCurrency.id} active{/if}" data-value="{$selectCurrency.id}">
                                            {$selectCurrency.prefix} {$selectCurrency.code}
                                        </a>
                                    </div>
                                {/foreach}
                            </div>
                        {/if}
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-default">{lang key='apply'}</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    {if !$loggedin && $adminLoggedIn}
        <a href="{$WEB_ROOT}/logout.php?returntoadmin=1" class="btn btn-return-to-admin" data-toggle="tooltip" data-placement="bottom" title="{if $adminMasqueradingAsClient}{lang key='adminmasqueradingasclient'} {lang key='logoutandreturntoadminarea'}{else}{lang key='adminloggedin'} {lang key='returntoadminarea'}{/if}">
            <i class="fas fa-redo-alt"></i>
            <span class="d-none d-md-inline-block">{lang key="admin.returnToAdmin"}</span>
        </a>
    {/if}

    {include file="$template/includes/generate-password.tpl"}

    {$footeroutput}

</body>
</html>
