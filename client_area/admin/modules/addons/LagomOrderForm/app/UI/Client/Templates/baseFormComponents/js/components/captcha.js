/**
 * Captcha Helper
 */
const captchaHelper = {
    captchaType: 'login',
    initializedCallbacks: false,
    captchaComponent: null,

    callbackEvent: function () { },
    onSuccessCallback: function (response) { },
    onFailCallback: function (error) { },
    initCaptcha: function () {
        this.initializeRecaptchaCallbacks();
        if (this.captchaType === 'hcaptcha-invisible') {
            return;
        }

        if (this.captchaType === 'recaptcha') {
            this.initRecaptcha();
            return;
        }

        const modal = $('#captchaContainerModal');
        if (modal.length) {
            const modalForCaptcha = $('#captchaContainerModal');
            if (modalForCaptcha.hasClass("modalForHCaptcha")) {
                this.initHCaptcha();
            }
            modalForCaptcha.modal();
        } else {
            this.captchaType = 'invisible';
            this.initInvisibleCaptcha();
        }
    },
    initInvisibleCaptcha: async function (siteKey) {
        if (typeof hcaptcha === 'undefined') {
            // Wait for the element with ID 'invisible' to be available in the DOM
            const captchaElement = document.getElementById('invisible');
            if (!captchaElement) {
                await this.sleep(100);
                return this.initInvisibleCaptcha(siteKey);
            }

            if (typeof grecaptcha === "undefined") {
                await this.sleep(100);
                this.initInvisibleCaptcha(siteKey);
            } else {
                if (!this.recaptchaClientId) {
                    this.recaptchaClientId = grecaptcha.render('invisible', {
                        'sitekey': siteKey,  // Your site key
                        'size': 'invisible',
                    });
                }
                grecaptcha.execute(this.recaptchaClientId);
            }
        } else {
            hcaptcha.execute()
        }

    },
    initHCaptcha: async function () {
        if (typeof window.hcaptcha === 'undefined') {
            console.log("Failed hCaptcha script load");
        } else {
            window.hcaptcha.render('hCaptchaDiv');
        }
    },

    sleep(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    },
    confirmCaptcha: function () {
        if (this.captchaComponent && typeof this.captchaComponent.confirm === 'function') {
            this.captchaComponent.confirm();
        }
    },
    initializeRecaptchaCallbacks: function () {
        if (!this.initializedCallbacks) {
            const self = this;
            jQuery(".g-recaptcha").each(function (t, e) {
                var n = jQuery(e),
                    i = n.closest("form"),
                    r = i.find(".btn-recaptcha"),
                    o = n.attr("id") ? n.attr("id").substring(1) : null;
                let callbackName = o + "Callback";
                // Override callback function
                window[callbackName] = self.callbackEvent;
            });
            this.initializedCallbacks = true;
        }
    },
    runSuccessCallback: function (response) {
        if (typeof this.onSuccessCallback === 'function') {
            this.onSuccessCallback(response);
        }
    }
};

/**
 * Captcha Component
 */
const captchaComponent = {
    template: '#t-mg-one-page-captcha',
    props: {
        component_id: {
            type: String,
            required: true,
        },
        component_namespace: {
            type: String,
            required: true,
        },
        component_index: {
            type: String,
            required: true,
        },
    },
    data: function () {
        return {
            'data': null,
            captchaCode: null,
            error: null,
            recaptchaFullInitialized: false,
            recaptchaKeyInitialized: false,
            recaptchaType: null,
            hcaptchaWidgetId: null
        }
    },
    computed: {
        captcha() {
            return this.$store.getters['cartStore/getCaptchaSettings']();
        },
        isSpinning() {
            return this.$store.getters['cartStore/getSpinners']()['captcha'];
        },
        isBlockedCaptcha() {
            return this.$store.getters['cartStore/getBlockedEvents']()['captcha'] > 1;
        },
        isVisible() {
            return this.captcha.setting === 'on' || (this.captcha.setting === 'offloggedin' && !this.userDetails.id);
        },
        userDetails() {
            return this.$store.getters['cartStore/getClient']();
        },
        orderSettings() {
            return this.$store.getters['cartStore/getWhmcsOrderSettings']();
        },
        captchaType() {
            return this.captcha.type || 'recaptcha';
        },
    },
    watch: {
        captchaType(newVal, oldVal) {
            this.setCaptchaTypeInHelper();
            if (newVal === 'hcaptcha-invisible' && this.isVisible) {
                this.initHCaptchaInvisible();
            } else if (this.captcha.type === 'invisible') {
                captchaHelper.initInvisibleCaptcha(this.captcha.siteKey)
            }
            else if (newVal !== oldVal && this.isVisible) {
                this.initCaptcha();
            }
        },
    },
    created() {
        setTimeout(() => {
            this.setCaptchaTypeInHelper();
            if (this.captchaType === 'hcaptcha' && this.isVisible) {
                this.createScript("https://js.hcaptcha.com/1/api.js?render=explicit");
            }
            if (this.captchaType === 'recaptcha' && this.isVisible) {
                this.initRecaptcha();  // Initialize regular reCAPTCHA
            } else if (this.captchaType === 'hcaptcha-invisible' && this.isVisible) {
                this.initHCaptchaInvisible();
            }
        }, 2000)

    },
    methods: {
        setCaptchaTypeInHelper() {
            captchaHelper.captchaType = this.captchaType;
            captchaHelper.captchaComponent = this;
        },
        confirmCaptcha(event) {
            event.preventDefault();
            this.confirm();
        },
        confirm() {
            const self = this;
            self.error = null;
            if (self.isBlockedCaptcha) {
                return false;
            }
            if (this.captchaType === 'hcaptcha-invisible') {
                window.hcaptcha.execute(self.hcaptchaWidgetId);
            } else if (this.captchaType === 'invisible') {
                this.confirmInvisibleCaptcha();
            } else {
                // Existing logic for other captcha types
                this.$store.dispatch('cartStore/confirmCaptcha', {
                    token: csrfToken,
                    code: this.captchaType === 'base' ? this.captchaCode : jQuery("#g-recaptcha-response").val(),
                    type: captchaHelper.captchaType,
                    hCaptchaResponse: $("textarea[name='h-captcha-response']").val()
                }).then(response => {
                    if ((response.notifications && response.notifications.length > 0)
                        && (response.appState && response.appState.captcha.confirmed !== true)) {
                        self.showError(response.notifications);
                        self.reloadCaptcha();
                    }
                    if (response.appState && response.appState.captcha.confirmed === true) {
                        self.closeCaptcha();
                        self.runCallback(response);
                        self.reloadCaptcha();
                        self.captchaCode = null;
                    }
                });
            }
        },
        confirmInvisibleCaptcha() {
            const self = this;
            self.error = null;
            this.$store.state.cartStore.app.captcha.confirmed = true;
            this.$store.state.cartStore.settings.captcha.isCompleted = true;

            grecaptcha.execute().then(function (token) {
                self.$store.dispatch('cartStore/confirmCaptcha', {
                    token: csrfToken,
                    code: grecaptcha.getResponse(),
                    type: 'recaptcha'
                }).then(response => {
                    if ((response.notifications && response.notifications.length > 0)
                        && (response.appState && response.appState.captcha.confirmed !== true)) {
                        self.showError(response.notifications);
                        self.confirmInvisibleCaptcha();
                    }
                    if (response.appState && response.appState.captcha.confirmed === true) {
                        self.closeCaptcha();
                        self.runCallback(response);
                        self.reloadCaptcha();
                        self.captchaCode = null;
                    }
                });
            });
        },
        confirmHCaptchaInvisible(token) {
            const self = this;
            // Przekazujemy token do serwera w celu weryfikacji
            self.$store.dispatch('cartStore/confirmCaptcha', {
                token: csrfToken,
                code: token,  // Przekazujemy token z hCaptcha
                type: 'hcaptcha-invisible',
                hCaptchaResponse: token // W przypadku hCaptcha invisible
            }).then(response => {
                if ((response.notifications && response.notifications.length > 0)
                    && (response.appState && response.appState.captcha.confirmed !== true)) {
                    self.showError(response.notifications);
                    // Resetuj hCaptcha w przypadku błędu
                    window.hcaptcha.reset(self.hcaptchaWidgetId);
                }
                if (response.appState && response.appState.captcha.confirmed === true) {
                    self.runCallback(response);
                    // Reset hCaptcha po poprawnym użyciu
                    window.hcaptcha.reset(self.hcaptchaWidgetId);
                }
            });
        },
        closeCaptcha() {
            if (this.isBlockedCaptcha) {
                return false;
            }
            this.error = null;
            $('#captchaContainerModal').modal('hide');
        },
        reloadCaptcha() {
            const self = this;
            if (self.captchaType === 'hcaptcha' && typeof hcaptcha !== 'undefined') {
                hcaptcha.reset();
            }

            let src = this.captcha.imgUrl;
            jQuery(jQuery('#inputCaptchaImageCheckout')).attr('src', src + '?nocache=' + (new Date()).getTime());
        },
        showError(notifications) {
            const captchaNotification = notifications.find(function(notification) {
                return notification.component === 'captcha';
            });
            if (captchaNotification) {
                this.error = captchaNotification.message;
            }
        },
        runCallback(response) {
            captchaHelper.runSuccessCallback(response);
        },
        initCaptcha() {
            const self = this;
            if (self.captchaType === 'base' || this.recaptchaFullInitialized === true) {
                return;
            }
            if (self.captchaType === 'hcaptcha-invisible') {
                // Initialization handled in mounted hook
                return;
            } else if (self.captcha.siteKey) {
                // Existing reCAPTCHA initialization
                recaptchaSiteKey = self.captcha.siteKey;
                self.recaptchaKeyInitialized = true;
                recaptchaLoadComplete = false;
                recaptchaCount = 0;
                self.$nextTick(function() {
                    WHMCS.recaptcha.register();
                    self.recaptchaFullInitialized = true;
                    captchaHelper.callbackEvent = self.captchaCallback;
                });
            } else {
                // Set type to 'base' if keys do not exist
                this.captchaType = 'base';
            }
        },
        createScript(src) {
            var htmlScriptElement = document.createElement("script")
            htmlScriptElement.setAttribute("src",src)
            document.body.appendChild(htmlScriptElement)
        },
        initRecaptcha: async function () {
            const self = this;
            // Wait for the element where reCAPTCHA should be rendered
            const captchaElement = document.getElementById('recaptcha-element');
            if (!captchaElement) {
                await new Promise(resolve => setTimeout(resolve, 100));
                return this.initRecaptcha();  // Retry initialization
            }
            if (typeof grecaptcha === "undefined") {
                await new Promise(resolve => setTimeout(resolve, 100))
                this.initRecaptcha();  // Retry until grecaptcha is available
            } else {
                // Render the reCAPTCHA widget if it hasn't been rendered yet
                if (!this.recaptchaClientId) {
                    this.recaptchaClientId = grecaptcha.render('recaptcha-element', {
                        'sitekey': self.captcha.siteKey,  // Your site key
                        'callback': function(token) {
                            self.confirmCaptcha(token);
                        }
                    });
                }
            }
        },
        initHCaptchaInvisible() {
            const self = this;
            if (typeof window.hcaptcha === 'undefined') {
                let script = document.createElement('script');
                script.src = 'https://js.hcaptcha.com/1/api.js?render=explicit';
                script.async = true;
                script.defer = true;
                document.head.appendChild(script);
                script.onload = () => {
                    self.renderHCaptchaInvisible();
                };
            } else {
                self.renderHCaptchaInvisible();
            }
        },
        renderHCaptchaInvisible() {
            const self = this;
            self.hcaptchaWidgetId = window.hcaptcha.render('hCaptchaInvisibleDiv', {
                'sitekey': self.captcha.siteKey,
                'size': 'invisible',
                'callback': function(token) {
                    if (token) {
                        self.confirmHCaptchaInvisible(token);
                    } else {
                        self.showError([{ component: 'captcha', message: 'Failed to complete captcha' }]);
                    }
                },
                'badge': 'bottomright'
            });
        },
        captchaCallback(val) {
            this.confirm();
        },
    },
    getCaptchaType() {
        return captchaHelper.captchaType;
    },
};

mgJsComponentHandler.addDefaultComponent('mg-one-page-captcha', captchaComponent);
