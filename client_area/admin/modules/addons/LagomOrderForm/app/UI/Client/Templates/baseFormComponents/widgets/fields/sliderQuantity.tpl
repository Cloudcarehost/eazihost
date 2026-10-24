<script type="text/x-template" id="t-mg-one-page-slider-input-field">
    <div :id="fieldId" class="panel panel--main has-slider" :class="[
        { 'section section--config-options' : (showNumber && field.isFirstInGroup) || (showNumber && field.groupSection.single_section != 'on')},
        { 'panel--first' : field.isFirstInGroup},
        { 'panel--section' : field.groupSection.single_section != 'on' || !Object.keys(field.groupSection).length}
    ]">
        <template v-if="(showNumber && field.isFirstInGroup) || (showNumber && field.groupSection.single_section != 'on')">
            <div class="section-number">X</div>
        </template>

        <!-- Section Header for First Group -->
        <template v-if="field.isFirstInGroup && field.groupSection.single_section == 'on'">
            <div class="section-header" :class="{ 'section-header--tooltip': field.isFirstInGroup && field.groupSection.section_description_type == 'tooltip'}">
                <h2 class="section-title">
                    <span v-html="field.groupSection.section_title"></span>
                </h2>
                <template v-if="field.groupSection.section_description_type == 'tooltip'">
                    <i data-toggle="tooltip"
                       :title="'<div class=\'tooltip-inner--lg\'>' + field.groupSection.section_description + '</div>'"
                       data-html="true"
                       class="lm lm-info section-tooltip">
                    </i>
                </template>
                <template v-if="field.groupSection.section_description_type == 'default' && field.groupSection.section_description">
                    <p class="section-desc">
                        <span v-html="field.groupSection.section_description"></span>
                    </p>
                </template>
            </div>
        </template>

        <!-- Alternative Section Header -->
        <template v-else-if="field.groupSection.single_section != 'on' || !Object.keys(field.groupSection).length">
            <div class="section-header panel-header" :class="{ 'section-header--tooltip': field.descriptionType == 'tooltip' && field.description}">
                <h2 class="section-title">
                    <span v-html="details.optionname"></span>
                </h2>
                <template v-if="(field.groupSection.single_section != 'on' || !Object.keys(field.groupSection).length) && !dataOptions.isUnlimited">
                    <div class="panel-range-select">
                        <button class="panel-range-btn panel-range-btn--decrease" @click="updateSlider('decrease')">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.5 5H0.5C0.223858 5 0 5.22386 0 5.5V6.5C0 6.77614 0.223858 7 0.5 7H11.5C11.7761 7 12 6.77614 12 6.5V5.5C12 5.22386 11.7761 5 11.5 5Z" fill="#ACAFB9"/>
                            </svg>
                        </button>
                        <input type="number"
                               @keyup="updateSlider('checktyping')"
                               :min="dataOptions.minValue"
                               :max="dataOptions.maxValue"
                               v-model="inputValue"
                               @input="(inputValue >= dataOptions.minValue && inputValue <= dataOptions.maxValue) ? updateSlider() : ''">
                        <button class="panel-range-btn panel-range-btn--increase" @click="updateSlider('increase')">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.5 5H7V0.5C7 0.367392 6.94732 0.240215 6.85355 0.146447C6.75979 0.0526784 6.63261 0 6.5 0L5.5 0C5.36739 0 5.24021 0.0526784 5.14645 0.146447C5.05268 0.240215 5 0.367392 5 0.5V5H0.5C0.367392 5 0.240215 5.05268 0.146447 5.14645C0.0526784 5.24021 0 5.36739 0 5.5L0 6.5C0 6.63261 0.0526784 6.75979 0.146447 6.85355C0.240215 6.94732 0.367392 7 0.5 7H5V11.5C5 11.6326 5.05268 11.7598 5.14645 11.8536C5.24021 11.9473 5.36739 12 5.5 12H6.5C6.63261 12 6.75979 11.9473 6.85355 11.8536C6.94732 11.7598 7 11.6326 7 11.5V7H11.5C11.6326 7 11.7598 6.94732 11.8536 6.85355C11.9473 6.75979 12 6.63261 12 6.5V5.5C12 5.36739 11.9473 5.24021 11.8536 5.14645C11.7598 5.05268 11.6326 5 11.5 5Z" fill="#ACAFB9"/>
                            </svg>
                        </button>
                    </div>
                </template>
                <template v-if="field.descriptionType == 'tooltip' && field.description">
                    <i data-toggle="tooltip"
                       :title="'<div class=\'tooltip-inner--lg\'>' + field.description + '</div>'"
                       data-html="true"
                       class="lm lm-info section-tooltip">
                    </i>
                </template>
                <template v-if="field.descriptionType == 'default' && field.description">
                    <p class="section-desc">
                        <span v-html="field.description"></span>
                    </p>
                </template>
            </div>
        </template>

        <!-- Panel Header -->
        <template v-if="field.groupSection.single_section == 'on'">
            <div class="panel-header">
                <template v-if="field.groupSection.single_section == 'on'">
                    <h5 class="panel-title">
                        <span v-html="details.optionname"></span>
                    </h5>
                </template>
                <template v-if="field.descriptionType == 'tooltip' && field.description">
                    <i data-toggle="tooltip"
                       :title="'<div class=\'tooltip-inner--lg\'>' + field.description + '</div>'"
                       data-html="true"
                       class="lm lm-info section-tooltip">
                    </i>
                </template>
                <template v-if="!dataOptions.isUnlimited">
                    <div class="panel-range-select">
                        <button class="panel-range-btn panel-range-btn--decrease" @click="updateSlider('decrease')">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.5 5H0.5C0.223858 5 0 5.22386 0 5.5V6.5C0 6.77614 0.223858 7 0.5 7H11.5C11.7761 7 12 6.77614 12 6.5V5.5C12 5.22386 11.7761 5 11.5 5Z" fill="#ACAFB9"/>
                            </svg>
                        </button>
                        <input type="number"
                               @keyup="updateSlider('checktyping')"
                               :min="dataOptions.minValue"
                               :max="dataOptions.maxValue"
                               v-model="inputValue"
                               @input="(inputValue >= dataOptions.minValue && inputValue <= dataOptions.maxValue) ? updateSlider() : ''">
                        <button class="panel-range-btn panel-range-btn--increase" @click="updateSlider('increase')">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.5 5H7V0.5C7 0.367392 6.94732 0.240215 6.85355 0.146447C6.75979 0.0526784 6.63261 0 6.5 0L5.5 0C5.36739 0 5.24021 0.0526784 5.14645 0.146447C5.05268 0.240215 5 0.367392 5 0.5V5H0.5C0.367392 5 0.240215 5.05268 0.146447 5.14645C0.0526784 5.24021 0 5.36739 0 5.5L0 6.5C0 6.63261 0.0526784 6.75979 0.146447 6.85355C0.240215 6.94732 0.367392 7 0.5 7H5V11.5C5 11.6326 5.05268 11.7598 5.14645 11.8536C5.24021 11.9473 5.36739 12 5.5 12H6.5C6.63261 12 6.75979 11.9473 6.85355 11.8536C6.94732 11.7598 7 11.6326 7 11.5V7H11.5C11.6326 7 11.7598 6.94732 11.8536 6.85355C11.9473 6.75979 12 6.63261 12 6.5V5.5C12 5.36739 11.9473 5.24021 11.8536 5.14645C11.7598 5.05268 11.6326 5 11.5 5Z" fill="#ACAFB9"/>
                            </svg>
                        </button>
                    </div>
                </template>
                <template v-if="field.descriptionType == 'default' && field.description">
                    <p class="panel-desc">
                        <span v-html="field.description"></span>
                    </p>
                </template>
            </div>
        </template>

        <!-- Range Slider Container -->
        <template v-if="visible && dataOptions.maxValue >= 1 && !dataOptions.isUnlimited">
            <div class="range-slider-container" :class="[
                { 'range-slider-container--no-price': dataOptions.pricePerOne == 0 && (field.hideZeroPrices || layoutSettings.configurableOptionsPrices == 'hide') && details.options[0].setupFee == 0}
            ]">
                <div class="range-slider-container-left" :class="[
                    { 'range-slider-container-left--setup-fee': details.options[0].setupFee > 0 && ((currencyPrefix || currencyPrefix == '') && (dataOptions.pricePerOne == 0 && !field.hideZeroPrices) || dataOptions.pricePerOne != 0) },
                    { 'mb-5': field.hideZeroPrices || layoutSettings.configurableOptionsPrices == 'hide'}
                ]">
                    <div class="range-slider-container-slider" data-range-slider :id="fieldId+'-slider'"></div>
                </div>
                <template v-if="(dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide') || dataOptions.pricePerOne != 0 || details.options[0].setupFee > 0">
                    <div class="range-slider-container-right">
                        <div class="range-slider-container-price">
                            <!-- Price Prefix -->
                            <template v-if="getPrice() && (dataOptions.pricePerOne != 0 || (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide'))">
                                <span class="range-slider-container-prefix">
                                    <span>{$MGLANG->absoluteT('LagomOrderForm','configurableOptions','quantity','price')}</span>
                                </span>
                            </template>
                            <template v-else-if="getSetupFee(true)">
                                <span class="range-slider-container-prefix">
                                    <span>{$MGLANG->absoluteT('LagomOrderForm','product', 'setupFee')}</span>
                                </span>
                            </template>

                            <input type="hidden" :name="field.name" data-range-input :value='inputValue'>

                            <!-- Price Value -->
                            <template v-if="(currencyPrefix || currencyPrefix == '') && (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide') || dataOptions.pricePerOne != 0 || details.options[0].setupFee > 0">
                                <span class="range-slider-container-value">
                                    <template v-if="product.paytype === 'free'">
                                        <span>{$MGLANG->absoluteT('LagomOrderForm','Free')}</span>
                                    </template>
                                    <template v-else>
                                        <template v-if="getPrice() && (dataOptions.pricePerOne != 0 || (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide'))">
                                            <span v-html="getPrice()"></span>
                                        </template>
                                        <template v-else-if="getSetupFee(true)">
                                            <span v-html="getSetupFee(true)"></span>
                                        </template>
                                    </template>
                                </span>
                            </template>

                            <!-- Setup Fee -->
                            <template v-if="product.paytype !== 'free' && getPrice() && (dataOptions.pricePerOne != 0 || (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide'))">
                                <template v-if="details.options[0].setupFee > 0">
                                    <span class="text-wrap" v-html="getSetupFee()"></span>
                                </template>
                                <template v-if="getSetupFee()">
                                    <span class="text-wrap">
                                        {$MGLANG->absoluteT('LagomOrderForm','product', 'setupFee')}
                                    </span>
                                </template>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <!-- Unlimited Input Panel -->
        <template v-else-if="visible && dataOptions.isUnlimited">
            <div class="panel panel-form">
                <div class="panel-body">
                    <div class="input-group--qty" :class="{ 'input-group': details.selectedoption.length < 117 }">
                        <div class="input-container input-container-qty">
                            <button class="panel-range-btn panel-range-btn--decrease" @click="updateSlider('decrease')">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.5 5H0.5C0.223858 5 0 5.22386 0 5.5V6.5C0 6.77614 0.223858 7 0.5 7H11.5C11.7761 7 12 6.77614 12 6.5V5.5C12 5.22386 11.7761 5 11.5 5Z" fill="#ACAFB9"/>
                                </svg>
                            </button>
                            <input type="number"
                                   :name="field.name"
                                   ref="qtyInput"
                                   v-model="inputValue"
                                   :min="dataOptions.minValue"
                                   @input="(inputValue >= dataOptions.minValue && inputValue <= dataOptions.maxValue) ? updateSlider() : ''"
                                   class="form-control form-control-qty">
                            <button class="panel-range-btn panel-range-btn--increase" @click="updateSlider('increase')">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M11.5 5H7V0.5C7 0.367392 6.94732 0.240215 6.85355 0.146447C6.75979 0.0526784 6.63261 0 6.5 0L5.5 0C5.36739 0 5.24021 0.0526784 5.14645 0.146447C5.05268 0.240215 5 0.367392 5 0.5V5H0.5C0.367392 5 0.240215 5.05268 0.146447 5.14645C0.0526784 5.24021 0 5.36739 0 5.5L0 6.5C0 6.63261 0.0526784 6.75979 0.146447 6.85355C0.240215 6.94732 0.367392 7 0.5 7H5V11.5C5 11.6326 5.05268 11.7598 5.14645 11.8536C5.24021 11.9473 5.36739 12 5.5 12H6.5C6.63261 12 6.75979 11.9473 6.85355 11.8536C6.94732 11.7598 7 11.6326 7 11.5V7H11.5C11.6326 7 11.7598 6.94732 11.8536 6.85355C11.9473 6.75979 12 6.63261 12 6.5V5.5C12 5.36739 11.9473 5.24021 11.8536 5.14645C11.7598 5.05268 11.6326 5 11.5 5Z" fill="#ACAFB9"/>
                                </svg>
                            </button>
                        </div>
                        <template v-if="(dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide') || dataOptions.pricePerOne != 0 || details.options[0].setupFee > 0">
                            <div class="range-slider-container-right" :class="[{ 'mt-2': details.selectedoption.length < 117 === false}]">
                                <div class="range-slider-container-price">
                                    <!-- Price Prefix -->
                                    <template v-if="getPrice() && (dataOptions.pricePerOne != 0 || (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide'))">
                                        <span class="range-slider-container-prefix">
                                            {$MGLANG->absoluteT('LagomOrderForm','configurableOptions','quantity','price')}
                                        </span>
                                    </template>
                                    <template v-else-if="getSetupFee(true)">
                                        <span class="range-slider-container-prefix">
                                            {$MGLANG->absoluteT('LagomOrderForm','product', 'setupFee')}
                                        </span>
                                    </template>

                                    <input type="hidden" :name="field.name" data-range-input :value='inputValue'>

                                    <!-- Price Value -->
                                    <template v-show="(currencyPrefix || currencyPrefix == '') && (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide') || dataOptions.pricePerOne != 0 || details.options[0].setupFee > 0">
                                        <span class="range-slider-container-value">
                                            <template v-if="product.paytype === 'free'">
                                                <span>{$MGLANG->absoluteT('LagomOrderForm','Free')}</span>
                                            </template>
                                            <template v-else>
                                                <template v-if="getPrice() && (dataOptions.pricePerOne != 0 || (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide'))">
                                                    <span v-html="getPrice()"></span>
                                                </template>
                                                <template v-else-if="getSetupFee(true)">
                                                    <span v-html="getSetupFee(true)"></span>
                                                </template>
                                            </template>
                                        </span>
                                    </template>

                                    <!-- Setup Fee -->
                                    <template v-if="product.paytype !== 'free' && getPrice() && (dataOptions.pricePerOne != 0 || (dataOptions.pricePerOne == 0 && !field.hideZeroPrices && layoutSettings.configurableOptionsPrices != 'hide'))">
                                        <template v-if="details.options[0].setupFee > 0">
                                            <span class="text-wrap" v-html="getSetupFee()"></span>
                                        </template>
                                        <template v-if="getSetupFee()">
                                            <span class="text-wrap">
                                                {$MGLANG->absoluteT('LagomOrderForm','product', 'setupFee')}
                                            </span>
                                        </template>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </template>
    </div>
</script>