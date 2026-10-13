<script type="text/x-template" id="t-mg-one-page-captcha-{$elementId|strtolower}"
        :component_id="component_id"
        :component_namespace="component_namespace"
        :component_index="component_index"
>
    <!-- hCaptcha-Invisible Integration -->
    <div v-if="captchaType === 'hcaptcha-invisible' && isVisible">
        <!-- The hCaptcha Invisible widget -->
        <div id="hCaptchaInvisibleDiv"></div>

        <!-- Badge for hCaptcha Invisible -->
        <div class="captcha-overlay-badge">
            <img src="{$systemURL}/assets/img/hcaptcha-logo.svg" alt="captcha.hcaptcha.tagLine">
            <div class="tooltip-text">
                {$MGLANG->absoluteT('LagomOrderForm','invisible-hcaptcha', 'text')}
            </div>
        </div>
    </div>

    <!-- Recaptcha Invisible -->
    <div v-else-if="captchaType === 'invisible' && isVisible">
        <form id="captchaForm">
            <div class="g-recaptcha" id="invisible" title="" :data-sitekey="captcha.siteKey" data-size="invisible" data-original-title="Required"></div>
            <button type="button" class="btn btn-primary has-loader btn-recaptcha hidden btn-recaptcha-invisible" @click="confirmCaptcha($event)">
                <span class="btn-text" v-bind:class="[isSpinning ? 'invisible' : '']">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal','confirm')}</span>
                <div class="btn-loader">
                    <div class="spinner spinner-light spinner-sm" v-if="isSpinning">
                        <div class="rect1"></div>
                        <div class="rect2"></div>
                        <div class="rect3"></div>
                        <div class="rect4"></div>
                        <div class="rect5"></div>
                    </div>
                </div>
            </button>
        </form>
    </div>

    <!-- Regular reCAPTCHA (non-invisible) -->
    <div v-else-if="captchaType === 'recaptcha' && isVisible">
        <form id="captchaForm">
            <!-- Modal content for reCAPTCHA -->
            <div class="modal fade modalForRecaptcha" id="captchaContainerModal" data-backdrop="static">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="lm lm-close"></i></button>
                            <h3 class="modal-title">{$MGLANG->absoluteT('LagomOrderForm','captcha', 'modal', 'change', 'title')}</h3>
                        </div>
                        <div class="modal-body">
                            <div id="recaptcha-element" class="g-recaptcha" :data-sitekey="captcha.siteKey"></div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary has-loader" @click="confirmCaptcha($event)">
                                <span class="btn-text" v-bind:class="[isSpinning ? 'invisible' : '']">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal','confirm')}</span>
                                <div class="btn-loader">
                                    <div class="spinner spinner-light spinner-sm" v-if="isSpinning">
                                        <div class="rect1"></div>
                                        <div class="rect2"></div>
                                        <div class="rect3"></div>
                                        <div class="rect4"></div>
                                        <div class="rect5"></div>
                                    </div>
                                </div>
                            </button>
                            <button type="button" class="btn btn-default" @click="closeCaptcha()">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal', 'close')}</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- hCaptcha Modal -->
    <div class="modal fade modalForHCaptcha" id="captchaContainerModal" data-backdrop="static" v-else-if="captchaType === 'hcaptcha' && isVisible">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="lm lm-close"></i></button>
                    <h3 class="modal-title">{$MGLANG->absoluteT('LagomOrderForm','captcha', 'modal', 'change', 'title')}</h3>
                </div>
                <div>
                    <div>
                        <div class="alert alert-danger alert-sm m-b-16" v-if="error" v-html="error"></div>
                        <form id="captchaForm">
                            <div class="modal-body">
                                <div id="hCaptchaDiv" class="h-captcha" :data-sitekey="captcha.siteKey"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary has-loader" @click="confirmCaptcha($event)">
                                    <span class="btn-text" v-bind:class="[isSpinning ? 'invisible' : '']">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal','confirm')}</span>
                                    <div class="btn-loader">
                                        <div class="spinner spinner-light spinner-sm" v-if="isSpinning">
                                            <div class="rect1"></div>
                                            <div class="rect2"></div>
                                            <div class="rect3"></div>
                                            <div class="rect4"></div>
                                            <div class="rect5"></div>
                                        </div>
                                    </div>
                                </button>
                                <button type="button" class="btn btn-default" @click="closeCaptcha()">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal', 'close')}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Other Captcha Types with Modal -->
    <div class="modal fade" id="captchaContainerModal" data-backdrop="static"
         v-else-if="captchaType != 'invisible' && captchaType != 'hcaptcha-invisible' && isVisible">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="lm lm-close"></i></button>
                    <h3 class="modal-title">{$MGLANG->absoluteT('LagomOrderForm','captcha', 'modal', 'change', 'title')}</h3>
                </div>

                <!-- Modal content for reCAPTCHA or other types -->
                <div v-if="captchaType !== 'base'">
                    <div v-if="recaptchaKeyInitialized">
                        <div class="alert alert-danger alert-sm m-b-16" v-if="error" v-html="error"></div>
                        <form id="captchaForm">
                            <div class="modal-body">
                                <div class="recaptcha-container center-block" id="captchaContainer">
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-primary has-loader btn-recaptcha" v-bind:class="[captchaType === 'invisible' ? 'btn-recaptcha-invisible' : '']" @click="confirmCaptcha($event)">
                                    <span class="btn-text" v-bind:class="[isSpinning ? 'invisible' : '']">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal','confirm')}</span>
                                    <div class="btn-loader">
                                        <div class="spinner spinner-light spinner-sm" v-if="isSpinning">
                                            <div class="rect1"></div>
                                            <div class="rect2"></div>
                                            <div class="rect3"></div>
                                            <div class="rect4"></div>
                                            <div class="rect5"></div>
                                        </div>
                                    </div>
                                </button>
                                <button type="button" class="btn btn-default" @click="closeCaptcha()">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal',  'close')}</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Modal content for base Captcha -->
                <div class="modal-body" v-if="captchaType === 'base'">
                    <div class="alert alert-danger alert-sm m-b-16" v-if="error" v-html="error"></div>
                    <div class="captcha-container" id="captchaContainer">
                        <p>{$MGLANG->absoluteT('LagomOrderForm','captcha', 'modal', 'change',  'description')}</p>
                        <div class="default-captcha input-group">
                            <div class="input-group-addon">
                                <img id="inputCaptchaImageCheckout" :src="captcha.imgUrl" align="middle"/>
                            </div>
                            <input id="inputCaptcha" type="text" name="code" maxlength="{$rawObject->getMaxLength()}"
                                   v-model="captchaCode" class="form-control" required
                                   data-toggle="tooltip" data-placement="right" data-trigger="manual"
                                   @keyup.enter="confirmCaptcha($event)"
                            />
                        </div>
                    </div>
                </div>
                <div class="modal-footer" v-if="captchaType === 'base'">
                    <button type="button" class="btn btn-primary has-loader" @click="confirmCaptcha($event)">
                        <span class="btn-text" v-bind:class="[isSpinning ? 'invisible' : '']">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal','confirm')}</span>
                        <div class="btn-loader">
                            <div class="spinner spinner-light spinner-sm" v-if="isSpinning">
                                <div class="rect1"></div>
                                <div class="rect2"></div>
                                <div class="rect3"></div>
                                <div class="rect4"></div>
                                <div class="rect5"></div>
                            </div>
                        </div>
                    </button>
                    <button type="button" class="btn btn-default" @click="closeCaptcha()">{$MGLANG->absoluteT('LagomOrderForm','captcha','modal',  'close')}</button>
                </div>
            </div>
        </div>
    </div>
</script>

<script src="https://www.google.com/recaptcha/api.js?render=explicit" defer async></script>
<style>
    /* Style for the badge container */
    .captcha-overlay-badge {
        position: fixed;
        bottom: 10px;
        right: 10px;
        padding: 10px;
        background-color: transparent; /* Keep the background transparent initially */
        border-radius: 4px;
        cursor: default;
        z-index: 100;
        text-align: center;
    }

    /* Adjusted size for the badge logo (10% bigger) */
    .captcha-overlay-badge img {
        display: inline-block;
        width: 58px; /* 10% bigger than the previously reduced size of 53px */
        height: auto;
        vertical-align: middle;
    }

    /* Style for the tooltip (slightly larger size and more space for text) */
    .captcha-overlay-badge .tooltip-text {
        visibility: hidden;
        opacity: 0;
        width: 350px; /* Slightly larger width */
        background-color: white; /* White background for the tooltip */
        color: black; /* Text color */
        border-radius: 4px;
        padding: 10px 20px; /* Added more padding for a roomier feel */
        position: absolute;
        bottom: 70px; /* Adjusted distance above the icon to keep it connected */
        right: 0;
        z-index: 101;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); /* Subtle shadow */
        text-align: left;
        transition: opacity 0.3s ease-in-out;
        font-size: 14px; /* Increased font size for better readability */
        line-height: 1.6;
        white-space: normal; /* Allow the text to wrap */
    }

    /* Tooltip text visible on hover */
    .captcha-overlay-badge:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
    }

    /* Link styling inside the tooltip */
    .captcha-overlay-badge .tooltip-text a {
        color: #007bff;
        text-decoration: underline;
    }

    .captcha-overlay-badge .tooltip-text a:hover {
        text-decoration: none;
    }
</style>

