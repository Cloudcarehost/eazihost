<script type="text/x-template" id="t-mg-one-page-checkbox-input-field">
    <div class="panel panel--main has-checkbox"
         v-if="visible"
         :id="fieldId"
         :class="[
            { 'section section--config-options': (showNumber && field.isFirstInGroup) || (showNumber && field.groupSection.single_section != 'on')},
            { 'panel--first': field.isFirstInGroup},
            { 'panel--section': field.groupSection.single_section != 'on' || !Object.keys(field.groupSection).length}
         ]">

        <!-- Section Number -->
        <template v-if="(showNumber && field.isFirstInGroup) || (showNumber && field.groupSection.single_section != 'on')">
            <div class="section-number">X</div>
        </template>

        <!-- First Group Section Header -->
        <template v-if="field.isFirstInGroup && field.groupSection.single_section == 'on'">
            <div class="section-header" :class="[{ 'section-header--tooltip': field.isFirstInGroup && field.groupSection.section_description_type == 'tooltip'}]">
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

        <!-- Non-First Group Panel Header -->
        <template v-else-if="!field.isFirstInGroup && field.groupSection.single_section == 'on'">
            <div class="panel-header">
                <h5 class="panel-title">
                    <span v-html="details.optionname"></span>
                </h5>
                <template v-if="field.descriptionType == 'tooltip' && field.description">
                    <i data-toggle="tooltip"
                       :title="'<div class=\'tooltip-inner--lg\'>' + field.description + '</div>'"
                       data-html="true"
                       class="lm lm-info section-tooltip">
                    </i>
                </template>
                <template v-if="field.descriptionType == 'default' && field.description">
                    <p class="panel-desc">
                        <span v-html="field.description"></span>
                    </p>
                </template>
            </div>
        </template>

        <!-- Alternative Section Header -->
        <template v-else>
            <div class="section-header" :class="[{ 'section-header--tooltip': field.descriptionType == 'tooltip' && field.description}]">
                <h2 class="section-title">
                    <span v-html="details.optionname"></span>
                </h2>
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

        <!-- First Group Panel Header -->
        <template v-if="field.isFirstInGroup && field.groupSection.single_section == 'on'">
            <div class="panel-header">
                <h5 class="panel-title">
                    <span v-html="field.details.optionname"></span>
                </h5>
                <template v-if="field.descriptionType == 'tooltip' && field.description">
                    <i data-toggle="tooltip"
                       :title="'<div class=\'tooltip-inner--lg\'>' + field.description + '</div>'"
                       data-html="true"
                       class="lm lm-info section-tooltip">
                    </i>
                </template>
                <template v-if="field.descriptionType == 'default' && field.description">
                    <p class="panel-desc">
                        <span v-html="field.description"></span>
                    </p>
                </template>
            </div>
        </template>

        <!-- Checkboxes Container -->
        <div class="row row-eq-height row-eq-height-xs" data-inputs-container>
            <div v-for="(opt, index) in details.options"
                 :value="index"
                 :class="[
                     { 'col-sm-6 col-md-4 col-xl-3': showNumber},
                     { 'col-sm-6 col-md-4': !showNumber}
                 ]">
                <div class="panel panel-check panel-check--checkbox"
                     :class="{ checked: value}"
                     data-virtual-input>
                    <div class="check">
                        <template v-if="value">
                            <span class="check-sign">
                                <i class="ls ls-check"></i>
                            </span>
                        </template>
                        <label>
                            <div class="checkbox-styled" :class="{ checked: value}">
                                <input class="icheck-control"
                                       type="checkbox"
                                       :value="opt.id"
                                       v-model="value"
                                       :name="field.name"/>
                            </div>
                            <div class="check-content">
                                <template v-if="!String(opt.nameonly).includes(',')">
                                    <h6>
                                        <span v-html="opt.nameonly"></span>
                                    </h6>
                                </template>
                                <template v-else>
                                    <h6 v-for="row in getNameRows(opt.nameonly)"
                                        class="check-title check-title--box">
                                        <span v-html="row.trim()"></span>
                                    </h6>
                                </template>

                                <!-- Price Display -->
                                <template v-if="product.paytype === 'free'">
                                    <p class="check-subtitle">
                                        <span>{$MGLANG->absoluteT('LagomOrderForm','Free')}</span>
                                    </p>
                                </template>
                                <template v-else-if="field.hideZeroPrices && opt.recurring == 0">
                                    <span></span>
                                </template>
                                <template v-else-if="opt.recurring == 0">
                                    <p class="check-subtitle">
                                        <span v-html="$store.getters['cartStore/getZeroPrice']('configurableOptionsPrices')"></span>
                                    </p>
                                </template>
                                <template v-else-if="(opt.recurring == '0.00' && !field.hideZeroPrices) || opt.recurring != '0.00'">
                                    <p class="check-subtitle">
                                        <span v-html="currency.prefix + getFormattedPrice(opt.recurring) + (layoutSettings.displayPriceSuffix ? (' ' + currency.suffix) : '')"></span>
                                    </p>
                                </template>

                                <!-- Setup Fee -->
                                <template v-if="product.paytype !== 'free'">
                                    <template v-if="parseFloat(opt.setupFee) > 0">
                                        <p class="check-subtitle">
                                            <span v-html="' + ' + currency.prefix + getFormattedPrice(opt.setupFee) + (layoutSettings.displayPriceSuffix ? (' ' + currency.suffix) : '')"></span>
                                            <span> {$MGLANG->absoluteT('LagomOrderForm','product', 'setupFee')}</span>
                                        </p>
                                    </template>
                                </template>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</script>