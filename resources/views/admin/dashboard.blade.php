<x-admin-layout>
    <x-slot name="header">
        {{ __('Dashboard') }}
    </x-slot>

    <div class="py-6">
        <div class="w-full mx-auto">
            <div class="p-4 dark: overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold">Sync WHMCS Plans to Database</h2>
                        <div class="flex justify-between items-center mb-6">
                            <a id="syncPlansBtn" href="{{ route('admin.whmcs.sync-plans') }}" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md transition duration-300 flex items-center">
                                <svg id="plansSpinner" class="animate-spin -ml-1 mr-2 h-5 w-5 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 10-8 10z"></path>
                                </svg>
                                <span id="plansBtnText">Sync Plans</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 dark: overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold">Sync WHMCS Currencies to Database</h2>
                        <button id="syncCurrenciesBtn" data-sync-url="{{ route('admin.whmcs.sync-currencies') }}" class="inline-flex items-center bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md transition duration-300" type="button">
                            <svg id="currenciesSpinner" class="animate-spin -ml-1 mr-2 h-5 w-5 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 10-8 10z"></path>
                            </svg>
                            <span id="currenciesBtnText">Sync Currencies</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="p-4 dark: overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 ">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-semibold">Sync WHMCS Domain TLD Pricing to Database</h2>
                        <button id="syncDomainPricingBtn" data-sync-url="{{ route('admin.whmcs.sync-domain-tld-pricing') }}" class="inline-flex items-center bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md transition duration-300" type="button">
                            <svg id="domainPricingSpinner" class="animate-spin -ml-1 mr-2 h-5 w-5 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4l3-3-3-3v4a8 8 0 10-8 10z"></path>
                            </svg>
                            <span id="domainPricingBtnText">Sync Domain Pricing</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="syncResultModal" class="fixed inset-0 z-50 hidden items-center justify-center px-4">
        <div class="absolute inset-0 bg-white opacity-50"></div>
        <div class="dark: rounded-lg shadow-xl max-w-lg w-full z-10 p-6">
            <div class="flex items-start justify-between">
                <h3 id="modalTitle" class="text-lg font-semibold text-gray-900 ">Sync Result</h3>
                <button id="closeModal" class="text-gray-500 hover:text-gray-700 ">&times;</button>
            </div>
            <div class="mt-4 text-sm text-gray-700 ">
                <p id="modalMessage">Processing...</p>
                <div id="modalCounts" class="mt-4 hidden">
                    <ul class="space-y-1">
                        <li><strong>Inserted:</strong> <span id="countInserted">0</span></li>
                        <li><strong>Updated:</strong> <span id="countUpdated">0</span></li>
                        <li><strong>Total processed:</strong> <span id="countTotal">0</span></li>
                    </ul>
                </div>
            </div>
            <div class="mt-6 text-right">
                <button id="modalOkBtn" class="bg-primary-hover hover:bg-orange-700 text-gray-900 font-medium py-2 px-4 rounded-md">OK</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const controls = {
                plans: {
                    button: document.getElementById('syncPlansBtn'),
                    spinner: document.getElementById('plansSpinner'),
                    text: document.getElementById('plansBtnText'),
                    idleText: 'Sync Plans',
                },
                currencies: {
                    button: document.getElementById('syncCurrenciesBtn'),
                    spinner: document.getElementById('currenciesSpinner'),
                    text: document.getElementById('currenciesBtnText'),
                    idleText: 'Sync Currencies',
                },
                domainPricing: {
                    button: document.getElementById('syncDomainPricingBtn'),
                    spinner: document.getElementById('domainPricingSpinner'),
                    text: document.getElementById('domainPricingBtnText'),
                    idleText: 'Sync Domain Pricing',
                },
            };
            const modal = document.getElementById('syncResultModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalMessage = document.getElementById('modalMessage');
            const modalCounts = document.getElementById('modalCounts');
            const countInserted = document.getElementById('countInserted');
            const countUpdated = document.getElementById('countUpdated');
            const countTotal = document.getElementById('countTotal');
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            function openModal() {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }

            async function runSync(event, type) {
                event.preventDefault();
                const control = controls[type];
                const button = control.button;

                if (button.dataset.syncing === 'true') return;

                button.dataset.syncing = 'true';
                button.setAttribute('disabled', 'disabled');
                button.setAttribute('aria-disabled', 'true');
                control.spinner.classList.remove('hidden');
                control.text.textContent = 'Syncing...';
                modalMessage.textContent = 'Processing...';
                modalCounts.classList.add('hidden');

                const url = button.href || button.dataset.syncUrl;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({}),
                    });
                    let result = null;

                    try {
                        result = await response.json();
                    } catch (error) {}

                    if (!response.ok) {
                        modalTitle.textContent = 'Failed';
                        modalMessage.textContent = result?.message || `Sync failed (HTTP ${response.status})`;
                    } else if (result?.ok) {
                        const summary = result.summary ?? {};

                        modalTitle.textContent = 'Success';
                        modalMessage.textContent = result.message || 'Synchronization completed successfully.';

                        if (type !== 'domainPricing') {
                            const inserted = type === 'plans' ? summary.plans_created : summary.currencies_created;
                            const updated = type === 'plans' ? summary.plans_updated : summary.currencies_updated;
                            const total = type === 'plans' ? summary.products_received : summary.currencies_received;

                            countInserted.textContent = inserted ?? 0;
                            countUpdated.textContent = updated ?? 0;
                            countTotal.textContent = total ?? ((inserted ?? 0) + (updated ?? 0));
                            modalCounts.classList.remove('hidden');
                        }
                    } else {
                        modalTitle.textContent = 'Failed';
                        modalMessage.textContent = result?.message || 'Unknown response from server.';
                    }
                } catch (error) {
                    console.error(error);
                    modalTitle.textContent = 'Failed';
                    modalMessage.textContent = 'Network error or request blocked.';
                } finally {
                    control.spinner.classList.add('hidden');
                    control.text.textContent = control.idleText;
                    button.removeAttribute('disabled');
                    button.removeAttribute('aria-disabled');
                    delete button.dataset.syncing;
                    openModal();
                }
            }

            controls.plans.button.addEventListener('click', (event) => runSync(event, 'plans'));
            controls.currencies.button.addEventListener('click', (event) => runSync(event, 'currencies'));
            controls.domainPricing.button.addEventListener('click', (event) => runSync(event, 'domainPricing'));
            document.getElementById('modalOkBtn').addEventListener('click', closeModal);
            document.getElementById('closeModal').addEventListener('click', closeModal);
            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') closeModal();
            });
        });
    </script>
</x-admin-layout>
