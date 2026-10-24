<script type="text/x-template" id="t-mg-one-page-order-addon-{$elementId|strtolower}"
        :component_id="component_id"
        :component_namespace="component_namespace"
        :component_index="component_index"
>
    <div class="section" :class="[{ 'section--full-width': !showNumber}]" v-if="isVisible">
        <div class="section-number" v-if="showNumber">X</div>
        <div class="section-header has-toolbar">
            <h2 class="section-title">{$MGLANG->absoluteT('LagomOrderForm','products','addons','section','title')}</h2>
            <div class="section-toolbar">
                <div class="search-group">
                    <div class="search-field search-field-sm">
                        <i class="search-field-icon lm lm-search"></i>
                        <form autocomplete="off">
                            <input type="text" id="table-search" class="form-control input-sm" placeholder="{$MGLANG->absoluteT('search')}" v-model="searchedWord">
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="section-body">
            <div class="mb-4" v-for="addon in availableAddons" v-if="availableAddons.length > 0 && isAddonAvailable(addon)">
                <div class="panel panel-addon panel-addon-custom" :class="[
                    { 'panel-addon--has-image has-icon': addon.image },
                    { 'checked': hasSelectedAddon(addon.id) }
                ]" 
                :style="[{ 'background-color' : addon.overrideColor ? '#' + addon.color : ''},]"
                >
                    <div class="panel-body p-4">
                        <div class="row">
                            <div class="col-md-7">
                                <h4 class="panel-title mb-3" v-html="addon.name"></h4>
                                <p class="panel-desc mb-4" v-html="addon.description.original"></p>

                            <div class="panel-actions">
                                <div v-if="!hasSelectedAddon(addon.id)">
                                    <button class="btn btn-primary-faded" data-toggle="modal" data-target="#orderAddonModal" @click="openModalAddon(addon)">
                                        {$MGLANG->absoluteT('LagomOrderForm','products','addons','order','add')}
                                    </button>
                                </div>
                                <div class="btn-group" v-else>
                                    <button class="btn btn-primary no-hover">{$MGLANG->absoluteT('LagomOrderForm','addons','order','added')}</button>
                                    <button type="button" class="btn btn-primary btn-icon" @click="removeAddon(addon.id)"><i class="ls ls-close"></i></button>
                                </div>
                                <div class="panel-actions-price ml-4">
                                    <div v-if="addon.pricings && addon.pricings[1] && addon.pricings[1].monthly">
                                        <span class="price price-lg d-block">
                                            <span v-html="addon.pricings[1].monthly.price + ' ' + addon.pricings[1].monthly.cycle"></span>
                                        </span>
                                        <span v-if="addon.pricings[1].monthly.setupFee && addon.pricings[1].monthly.rawSetupFee !== '0.00'"
                                            class="setup-fee d-block text-muted"
                                            v-html="'+ ' + addon.pricings[1].monthly.setupFee + ' ' + '{$MGLANG->absoluteT('LagomOrderForm','product','setupFee')}'"
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-icon" v-if="addon.image" :class="[
                        { 'panel-icon--default': addon.illustrationType == 'default'},
                        { 'panel-icon--icon': addon.illustrationType == 'iconType'},
                        { 'panel-icon--illustration': addon.illustrationType == 'illustrationType'},
                        { 'panel-icon--illustration-small': addon.illustrationType == 'illustrationSmallType'}
                    ]">
                        <img :src="addon.image" alt="">
                    </div>
                    <span class="check-sign"><i class="ls ls-check"></i></span>
                </div>
            </div>

            <div class="message message-danger message-lg message-no-data" v-if="availableAddons.length == 0">
                <div class="message-icon">
                    <i class="lm lm-close"></i>
                </div>
                <h3 class="message-text message-title">{$MGLANG->absoluteT('LagomOrderForm','products','addons','alert','noAddons')}</h3>
            </div>

            <div class="modal fade" id="orderAddonModal">
                <div class="modal-dialog">
                    <div class="modal-content" v-if="addonToModal">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="lm lm-close"></i></button>
                            <h3 class="modal-title">{$MGLANG->absoluteT('LagomOrderForm','products','addons','select','product','title')}</h3>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <p>{$MGLANG->absoluteT('LagomOrderForm','products','addons','select','description','product')}</p>
                                <select class="form-control" v-model="selectedProduct">
                                    <option v-for="hosting in addonToModal.hostings" :value="hosting.hostingId">
                                        <span v-if="hosting.productDomain" v-html="hosting.productName + ' - ' + hosting.productDomain"></span>
                                        <span v-else v-html="hosting.productName"></span>
                                    </option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary" @click="addAddon()">{$MGLANG->absoluteT('LagomOrderForm','products','addons','select','product','add')}</button>
                            <button type="button" class="btn btn-default" @click="closeModalAddon()">{$MGLANG->absoluteT('LagomOrderForm','products','addons','select','product','cancel')}</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</script>