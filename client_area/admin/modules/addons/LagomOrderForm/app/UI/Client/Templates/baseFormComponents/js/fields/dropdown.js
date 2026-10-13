const dropdownInput = {
    template: '#t-mg-one-page-dropdown-input-field',
    props: {
        field: {
            type: Object,
            required: true
        },
        data: {
            type: Object,
            required: true
        }
    },
    data: function(){
        return{
            value: null,
            interactive: false,
            selectedOption: null,
            filteredGroup: [],
            activeGroup: null,
            isBoxSelected: false,
            groupId: 0,
            groupSuboptions: [],
            tmpOption: null,
        }
    },
    computed: {
        visible: {
            get(){
                return this.field.billingCycles[Object.keys(this.field.billingCycles)[0]] !== undefined;
                //return this.field.billingCycles[this.billingCycle] !== undefined;//if is supported for billing cycle
            }

        },
        configurableOptions: {
            get() {
                return this.$store.getters['cartStore/getProductConfigurableOptions']()
            }
        },
        product: {
            get() {
                return this.$store.getters['cartStore/getSelectedProductDetails']();
            }
        },
        details: {
            get(){
                let self = this;
                let details = this.field.details;
                    details.options.map((singleOption, singleOptionIndex) => {
                        if(parseFloat(singleOption.fullprice) == 0) {
                            if (this.product.paytype === "free" || singleOption.fullprice === 0) {
                                singleOption.name = singleOption.nameonly + ' - ' + mgPageLang.translate(['LagomOrderForm','Free'])
                            }
                            else if(self.layoutSettings.displayPriceSuffix) {
                                singleOption.name = singleOption.nameonly + ' ' + self.currency.prefix + this.getFormattedPrice(singleOption.fullprice) + ' ' + self.currency.suffix
                            }
                            else {
                                singleOption.name = singleOption.nameonly + ' ' + self.currency.prefix + this.getFormattedPrice(singleOption.fullprice)
                            }
                        }
                    })


                return details
            }
        },
        billingCycle: {
            get() {
                return this.$store.getters['cartStore/getSelectedProductCycle']();
            }
        },
        layoutSettings: {
            get() {
                return this.$store.getters['cartStore/getLayoutSettings']();
            }
        },
        currency: {
            get() {
                return this.$store.getters['cartStore/getSelectedCurrency']();
            },
        },
        showNumber: {
            get() {
                return this.$store.getters['cartStore/shouldShowNumber']();
            }
        },
        isOneStep:{
            get(){
                return this.$store.getters['cartStore/isOneStep']();
            }
        },
        requestedConfigOption:{
            get(){
                return this.$store.getters['cartStore/getRequestedConfigOption']();
            }
        },
        selectedConfigOptions: {
            get(){
                const product = this.$store.getters['cartStore/getSelectedProduct']()
                if (product.configoptions) {
                    return Object.values(product.configoptions)
                }
                return []
            }
        },
    },
    watch:{
        value: function(value){
            if(!this.interactive){
                return;
            }
            if(value == -1) {
                this.isBoxSelected = false
            }

            this.data[this.field.id] = value;
        },
        activeGroup: function(value) {
            let self = this;
            if(this.field.groups.length) {
                const filteredGroup = this.field.groups.filter(group => group.id == value)
                if (!filteredGroup.length) return;
                this.filteredGroup = filteredGroup
            }

            if(self.field.displayType != 'osBox' && self.filteredGroup.length) {
                this.value = this.filteredGroup[0].suboptions[Object.keys(this.filteredGroup[0].suboptions)[0]].id
            }
        },
        field: function(value){
            if(value.groups.length && this.activeGroup) {
                this.filteredGroup = value.groups.filter(group => group.id == this.activeGroup)
                this.details.options.find(singleOption => {
                    if(singleOption.id == this.value) {
                        this.selectedOption = singleOption
                    }
                })
            }
        },
        visible: function(value) {
            this.$nextTick(() => {
                if(value) {
                    this.isSliderMoving = false
                    this.handleNavTouchScroll(this.$refs.tabSlider, this.$refs.tabSliderContainer)
                }
            })
        }
    },
    created(){
        let self = this;
        this.$nextTick(() => {
            //select first option from selected group
            if(Object.keys(this.field.groups).length) {
                var firstGroupSuboptions = null
                for(let i = 0; i < this.field.groups.length; i++) {
                    if(this.field.groups[i].enable) {
                        self.activeGroup = this.field.groups[i].id
                        firstGroupSuboptions = this.field.groups[i].suboptions
                        break;
                    }
                }
                if(firstGroupSuboptions.length) {
                    this.data[this.field.id] = firstGroupSuboptions[Object.keys(firstGroupSuboptions)[0]].id
                }
                this.value = firstGroupSuboptions[Object.keys(firstGroupSuboptions)[0]].id
                this.selectedOption = firstGroupSuboptions[Object.keys(firstGroupSuboptions)[0]]
                this.isBoxSelected = true;
            }
            this.interactive = true;
            setTimeout(() => {
                if (this.requestedConfigOption) {
                    this.selectURLConfigOption()
                }
            },1 )


        })

        if(!this.data[this.field.id]) {
            this.data[this.field.id] = this.details.options[0].id
            this.value = this.details.options[0].id
        }
        else {
            this.value = this.data[this.field.id]
        }
        this.$nextTick(() => {this.interactive = true;})
        setTimeout(() => {
            if (this.requestedConfigOption) {
                this.selectURLConfigOption()
            }
        },1 )
    },

    methods: {
        getFormattedPrice(price) {
            return formatPrice.getFormattedPrice(price, this.currency.format)
        },
        changeGroup(event, group, groupIndex)
        {
            event.preventDefault();

            if(!this.isSliderMoving) {
                if (this.isBlockedPage)
                {
                    return;
                }
                this.activeGroup = group.id;
            }
        },
        changeOption(event, option,  group = null){
            this.selectedOption = option
            this.value = option.id
            if (this.checkIfSuboptionExists(group, option.id)) {
                this.activeGroup = group
            }
        },
        getNameRows(name) {
            const separator = ','
            return name.includes(separator) ? name.split(separator) : name
        },
        getFilteredSuboptions()
        {
            if (this.field.groups.length && this.filteredGroup.length) {
                this.groupSuboptions = this.filteredGroup[0].suboptions
                this.groupId = this.activeGroup
                return this.filteredGroup[0].suboptions;
            }
            return this.groupSuboptions.length && this.activeGroup ? this.groupSuboptions : this.details.options;
        },
        getAllSuboptions()
        {
            return this.details.options;
        },
        getGroupId() {
            return this.groupId ? this.groupId : this.activeGroup
        },
        selectURLConfigOption() {
            const requestedOption = this.selectedConfigOptions.filter(item => item != 0);
            if (requestedOption.length) {
                requestedOption.forEach(val => {
                    let foundOption = null;
                    let groupId = null;

                    this.field.groups.forEach(group => {
                        const suboptionFound = Object.values(group.suboptions).find(suboption => suboption.id == val);
                        if (suboptionFound) {
                            foundOption = suboptionFound;
                            groupId = group.id;
                        }
                    });
                    if (foundOption && groupId !== null) {
                        this.changeOption(null, foundOption, groupId);
                    } else {
                        const opt = this.getAllSuboptions().find(item => item.id == val)
                        if (opt) {
                            this.changeOption(null, opt);
                        }
                    }
                });
            }
        },
        getOptionPrice(opt) {
            if ((this.product.paytype === 'free' || !opt.fullprice) && this.field.hideZeroPrices) {
                return ''
            }
            let price = this.product.paytype === 'free' ? 0 : parseFloat(opt.fullprice)
            return price ?
                this.currency.prefix +
                this.getFormattedPrice(price)
                + (this.layoutSettings.displayPriceSuffix ? (' ' + this.currency.suffix) : '')
                : this.$store.getters['cartStore/getZeroPrice']('configurableOptionsPrices')
        },
        getOptionSetupFee(opt) {
            opt.setup = parseFloat(opt.setup)
            if ((this.product.paytype === 'free' && this.field.hideZeroPrices) || opt.setup == 0) {
                return ''
            }

            let setupFee = this.product.paytype === 'free' ? 0 : opt.setup
            return setupFee ?
                '+ ' + this.currency.prefix +
                this.getFormattedPrice(setupFee)
                + (this.layoutSettings.displayPriceSuffix ? (' ' + this.currency.suffix) : '')
                : this.$store.getters['cartStore/getZeroPrice']('configurableOptionsPrices')
        },
        checkIfSuboptionExists(groupId, suboptionId) {
            if (Array.isArray(this.field.groups)) {
                const group = this.field.groups.find(group => group.id === groupId);
                if (group) {
                    // Sprawdzenie czy suboptions istnieje i jest przekształcalne do tablicy
                    const suboptionsArray = Array.isArray(group.suboptions) ? group.suboptions : Object.values(group.suboptions);
                    return suboptionsArray.some(suboption => suboption.id === suboptionId);
                }
            }
            return false;
        }
    }
};
