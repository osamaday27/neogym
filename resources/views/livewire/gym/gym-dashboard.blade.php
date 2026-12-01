<div data-id-dashboard>
    @foreach (['success' => 'ri-check-double-line', 'error' => 'ri-error-warning-line'] as $flash => $flashIcon)
        @if (session()->has($flash))
            <div class="alert alert-{{ $flash === 'error' ? 'danger' : 'success' }} alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="{{ $flashIcon }}"></i> {{ session($flash) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- Hidden global barcode listener: scanning works from any module --}}
    @can(\App\Support\GymPermissions::ATTENDANCE)
        <div style="position: fixed; left: -10000px; opacity: 0; pointer-events: none; width: 1px; height: 1px; overflow: hidden;">
            @livewire('gym.quick-check-in', ['isGlobal' => true], key('global-barcode-handler'))
        </div>
    @endcan

    @if (! $activeTab)
        <x-irondesk.empty-state icon="lock" title="{{ app()->getLocale() === 'ar' ? 'لا توجد صلاحيات' : 'No modules assigned' }}"
            text="{{ app()->getLocale() === 'ar' ? 'اطلب من المسؤول منحك صلاحية على أحد الأقسام.' : 'Ask an administrator to grant you access to a module.' }}" />
    @elseif ($group && $activeTab !== 'overview')
        @php $current = $group['modules'][$activeTab]; @endphp
        <div class="id-module-head id-anim">
            <span class="id-module-head__icon"><i class="{{ $current['icon'] }}"></i></span>
            <div>
                <h2>{{ $current['label'] }}</h2>
                <p>{{ $group['label'] }} · {{ $current['description'] }}</p>
            </div>
        </div>

        @if (count($group['modules']) > 1)
            <div class="id-features id-stagger" role="tablist">
                @foreach ($group['modules'] as $key => $module)
                    <button type="button" role="tab" aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}"
                        class="id-feature id-lift {{ $activeTab === $key ? 'is-active' : '' }}"
                        wire:click="changeTab('{{ $key }}')">
                        <span class="id-feature__icon"><i class="{{ $module['icon'] }}"></i></span>
                        <span class="min-w-0">
                            <span class="id-feature__title d-block">{{ $module['label'] }}</span>
                            <span class="id-feature__desc d-block">{{ $module['description'] }}</span>
                        </span>
                    </button>
                @endforeach
            </div>
        @endif
    @endif

    <div wire:loading.delay wire:target="changeTab" class="w-100 mb-3">
        <div class="progress"><div class="progress-bar progress-bar-striped progress-bar-animated w-100"></div></div>
    </div>

    <div wire:loading.remove wire:target="changeTab">
        @switch($activeTab)
            @case('overview') @livewire('gym.overview-dashboard', [], key($componentKey)) @break
            @case('checkin') @livewire('gym.quick-check-in', ['isGlobal' => false], key($componentKey)) @break
            @case('members') @livewire('gym.member-management', [], key($componentKey)) @break
            @case('sales') @livewire('gym.sales-management', [], key($componentKey)) @break
            @case('subscriptions') @livewire('gym.subscription-plan-management', [], key($componentKey)) @break
            @case('privateplan') @livewire('gym.private-plan-management', [], key($componentKey)) @break
            @case('classes') @livewire('gym.classes-management', [], key($componentKey)) @break
            @case('trainers') @livewire('gym.trainer-management', [], key($componentKey)) @break
            @case('attendance') @livewire('gym.attendance-management', [], key($componentKey)) @break
            @case('offers_management') @livewire('gym.offers-management', [], key($componentKey)) @break
            @case('coupons') @livewire('gym.coupons', [], key($componentKey)) @break
            @case('payments') @livewire('gym.payment-management', [], key($componentKey)) @break
            @case('expenses') @livewire('gym.expenses-management', [], key($componentKey)) @break
            @case('reports') @livewire('gym.report-center', [], key($componentKey)) @break
        @endswitch
    </div>
</div>
<style>

    .global-toast-container {
        position: fixed;
        top: 80px;
        left: 20px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        gap: 10px;
        max-width: 450px;
    }

    .global-toast {
        padding: 16px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 16px -6px rgba(15, 23, 42, .14);
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        font-size: 15px;
        animation: slideIn 0.4s ease;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
    }

    .global-toast i {
        font-size: 24px;
    }

    .global-toast-success {
        background: linear-gradient(135deg, #16A34A 0%, #15803D 100%);
        color: white;
    }

    .global-toast-error {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }

    .global-toast-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
    }

    .global-toast-info {
        background: linear-gradient(135deg, #1E293B 0%, #0F172A 100%);
        color: white;
    }

    @keyframes slideIn {
        from {
            transform: translateX(-120%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }

        to {
            transform: translateX(-120%);
            opacity: 0;
        }
    }
</style>

<div class="global-toast-container" id="toast"></div>
<audio id="beep"
    src="data:audio/wav;base64,UklGRnoGAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQoGAACBhYqFbF1fdJivrJBhNjVgodDbq2EcBj+a2/LDciUFLIHO8tiJNwgZaLvt559NEAxQp+PwtmMcBjiR1/LMeSwFJHfH8N2QQAoUXrTp66hVFApGn+DyvmwhBSyFzvLZizcIGWi778eeUBAMUKjk77RlHAU2kNfyzXksBSh+zPLaizsKGGm98eeXTg8MUKzn8LJoJAYuiNXzx3YpBSt+zPDdjzwKF2m79+eaUBENUKvl8LJsJgcrgM/z2Ik5CRdntO3nnVEPDFCq5O+zZxwFM4/W88p3KgUnd8vv3I9ACBRhtezwpm0iByJ7zvLRgDUGFWO38eeZURALTqnj8LBqJAYug9D03YY2Bhdjt+3mnFEQDE+p4++zaycHK37N8tmJOQkWZ7Ts8KZUEQ1Pq+Tvs2gnByx/zfPaiTkJFmez7fCjUhEMTqrk77NnHAY0kNbzzHcpByd1y+/cjj8IFGCz6/CmbiMHJHzN8tGANgYVY7fw5plREAtOqeTwsGonBiyB0PTdhjYGF2G37OadURINT6nl77NrJwcsfM3y2Io5CRZptO3wnlIRDU+s5PGwaScHK3/N89qJOQoWZ7Ts8KVSEAxOquPvs2gcBjSP1vPLdygFJ3bL8NuPPwgUYLPr8KZuIwckfM3y0YA2BhVjt/DnmlEQC06p5PCwaicGK4HR9N2GNgYXYrfs5p1REg1PqeXvtGwpByx7zfLZijkJFme07PCgUhIMT6vk8LFoJgYqf83z2ok5CRVotO3xpVMSC02p5PCxaCUHK3/O9N2HNwYXY7jv6KBTEg1PqeXvtG0qCCp7zvLZizsJFWe07PChUxINT6jj8LJpJQYqgM/z2ok3CRVntO3xpVMSDE+o5O+1bCoIKXrO8tmKOwkWZ7Ts8aJUEgxOpuPwsWklBymAz/Paijc="
    preload="auto"></audio>

<script>
    (function() {
        'use strict';

        let buffer = "";
        let timer = null;
        let lastTime = 0;
        let processing = false;

        function showToast(msg, type) {
            const container = document.getElementById('toast');
            if (!container) return;

            try {
                const audio = document.getElementById('beep');
                if (audio) {
                    audio.volume = 0.3;
                    audio.play().catch(() => {});
                }
            } catch (e) {}

            const icons = {
                success: 'ri-checkbox-circle-fill',
                error: 'ri-error-warning-fill',
                warning: 'ri-alarm-warning-fill',
                info: 'ri-information-fill'
            };

            const toast = document.createElement('div');
            toast.className = `global-toast global-toast-${type}`;
            toast.innerHTML = `<i class="${icons[type]}"></i><span>${msg}</span>`;
            container.appendChild(toast);

            setTimeout(() => {
                toast.style.animation = 'slideOut 0.4s ease';
                setTimeout(() => toast.remove(), 400);
            }, 5000);
        }

        function sendCode(code) {
            if (processing || !window.Livewire) {
                console.log('⏸️ Skipped - processing or no Livewire');
                return;
            }

            processing = true;
            console.log('📦 Sending barcode:', code);
            showToast('جاري البحث عن: ' + code, 'info');

            try {
                const components = window.Livewire.all();
                console.log('🔍 Total components:', components.length);

                let found = false;
                let attempts = 0;

                // محاولة 1: البحث عن Global Component
                for (let comp of components) {
                    attempts++;
                    try {
                        // طريقة 1: باستخدام get
                        if (comp.get) {
                            try {
                                const isGlobal = comp.get('isGlobal');
                                const memberCode = comp.get('member_code');

                                if (isGlobal === true || isGlobal === 'true' || isGlobal === '1' || isGlobal ===
                                    1) {
                                    console.log('✅ Found Global Component via get()!');
                                    comp.set('member_code', code);

                                    setTimeout(() => {
                                        comp.call('searchMember').catch(err => {
                                            console.error('Error calling searchMember:', err);
                                        });
                                        console.log('🚀 searchMember called');
                                    }, 150);

                                    found = true;
                                    break;
                                }
                            } catch (e) {
                                // تجاهل وكمل
                            }
                        }

                        // طريقة 2: باستخدام __instance
                        if (!found && comp.__instance) {
                            const data = comp.__instance.data || {};
                            if (data.isGlobal === true || data.isGlobal === 'true') {
                                console.log('✅ Found Global Component via __instance!');

                                if (comp.set) {
                                    comp.set('member_code', code);
                                } else if (comp.__instance) {
                                    comp.__instance.data.member_code = code;
                                }

                                setTimeout(() => {
                                    if (comp.call) {
                                        comp.call('searchMember').catch(err => {
                                            console.error('Error calling searchMember:', err);
                                        });
                                    } else if (comp.__instance && comp.__instance.call) {
                                        comp.__instance.call('searchMember');
                                    }
                                    console.log('🚀 searchMember called');
                                }, 150);

                                found = true;
                                break;
                            }
                        }

                        // طريقة 3: باستخدام $wire
                        if (!found && comp.$wire) {
                            const isGlobal = comp.$wire.isGlobal || comp.$wire.get('isGlobal');
                            if (isGlobal === true || isGlobal === 'true') {
                                console.log('✅ Found Global Component via $wire!');
                                comp.$wire.member_code = code;

                                setTimeout(() => {
                                    comp.$wire.call('searchMember').catch(err => {
                                        console.error('Error calling searchMember:', err);
                                    });
                                    console.log('🚀 searchMember called');
                                }, 150);

                                found = true;
                                break;
                            }
                        }

                    } catch (e) {
                        console.log('⚠️ Component ' + attempts + ' check error:', e.message);
                    }
                }

                // محاولة 2: لو مفيش Global، استخدم أي QuickCheckIn component
                if (!found) {
                    console.log('🔄 Trying any QuickCheckIn component...');

                    for (let comp of components) {
                        try {
                            if (comp.get) {
                                const memberCode = comp.get('member_code');
                                if (memberCode !== undefined && memberCode !== null) {
                                    console.log('✅ Found QuickCheckIn component (fallback)!');
                                    comp.set('member_code', code);

                                    setTimeout(() => {
                                        comp.call('searchMember').catch(err => {
                                            console.error('Error calling searchMember:', err);
                                        });
                                        console.log('🚀 searchMember called (fallback)');
                                    }, 150);

                                    found = true;
                                    break;
                                }
                            }
                        } catch (e) {
                            // تجاهل
                        }
                    }
                }

                // محاولة 3: استخدام الـ input مباشرة
                if (!found) {
                    console.log('🔄 Trying input method...');
                    const input = document.getElementById('member_code_input');
                    if (input) {
                        input.value = code;
                        input.dispatchEvent(new Event('input', {
                            bubbles: true
                        }));

                        setTimeout(() => {
                            const enterEvent = new KeyboardEvent('keydown', {
                                key: 'Enter',
                                keyCode: 13,
                                code: 'Enter',
                                which: 13,
                                bubbles: true,
                                cancelable: true
                            });
                            input.dispatchEvent(enterEvent);
                            console.log('🚀 Enter triggered on input');
                        }, 150);

                        found = true;
                    }
                }

                if (!found) {
                    console.error('❌ No QuickCheckIn component found!');
                    console.log('Available components:', components.map((c, i) => {
                        try {
                            return {
                                index: i,
                                name: c.name || c.__instance?.name || 'unknown',
                                hasGet: !!c.get,
                                hasWire: !!c.$wire,
                                hasInstance: !!c.__instance
                            };
                        } catch (e) {
                            return {
                                index: i,
                                error: e.message
                            };
                        }
                    }));
                    showToast('❌ خطأ: لم يتم العثور على نظام التسجيل', 'error');
                }

            } catch (e) {
                console.error('❌ Critical Error:', e);
                showToast('❌ حدث خطأ في معالجة الباركود: ' + e.message, 'error');
            }

            setTimeout(() => {
                processing = false;
                console.log('🔓 Processing unlocked');
            }, 3000);
        }

        // منع بحث المتصفح
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'f') {
                const active = document.activeElement;
                if (!active || (active.tagName !== 'INPUT' && active.tagName !== 'TEXTAREA')) {
                    e.preventDefault();
                    e.stopPropagation();
                    return false;
                }
            }
        }, true);

        // الباركود سكانر - يشتغل في كل التابات
        document.addEventListener('keydown', function(e) {
            const active = document.activeElement;
            const input = document.getElementById('member_code_input');

            // ✅ مفاتيح خاصة (تعمل لو الـ input موجود)
            if (input) {
                if (e.key === 'Escape') {
                    e.preventDefault();
                    input.value = '';
                    input.focus();
                    buffer = "";
                    return;
                }

                if (e.key === 'F1') {
                    e.preventDefault();
                    input.focus();
                    input.select();
                    return;
                }
            }

            // لو في input تاني مركز - سيبه
            if (active && (active.tagName === 'INPUT' || active.tagName === 'TEXTAREA' || active
                    .isContentEditable)) {
                if (!input || active.id !== 'member_code_input') {
                    return;
                }
            }

            // لو في modal - stop
            if (document.querySelector('.modal.show')) return;

            // تجاهل modifier keys
            if (e.altKey) return;
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() !== 'f') return;
            if (['Shift', 'Tab', 'Control', 'Alt', 'CapsLock'].includes(e.key)) return;

            const now = Date.now();
            if (now - lastTime > 150) buffer = "";
            lastTime = now;

            // جمع الأحرف
            if (e.key.length === 1 && /[a-zA-Z0-9\-]/.test(e.key)) {
                buffer += e.key;
                console.log('📝 Buffer:', buffer);

                // لو في input - حط فيه الأحرف
                if (input) {
                    input.value = buffer;
                    input.focus();
                }

                e.preventDefault();
                e.stopPropagation();
            }

            // Enter = إرسال
            if (e.key === 'Enter' && buffer.length >= 5) {
                e.preventDefault();
                e.stopPropagation();

                const code = buffer.trim().toUpperCase();
                console.log('🎯 BARCODE COMPLETE:', code);
                sendCode(code);
                buffer = "";
                if (input) input.value = "";
                return false;
            }

            clearTimeout(timer);
            timer = setTimeout(() => {
                if (buffer.length > 0) {
                    console.log('⏰ Buffer cleared (timeout)');
                }
                buffer = "";
            }, 300);
        }, true);

        // تركيز تلقائي على input (في overview فقط)
        function focusQuickCheckinInput() {
            const input = document.getElementById('member_code_input');
            const overview = document.getElementById('overview-display');
            const modal = document.querySelector('.modal.show');

            if (input && overview && !modal) {
                setTimeout(() => {
                    const active = document.activeElement;
                    if (!active || (active.tagName !== 'INPUT' && active.tagName !== 'TEXTAREA')) {
                        input.focus();
                    }
                }, 100);
            }
        }

        // تركيز عند تحميل الصفحة
        if (typeof Livewire !== 'undefined') {
            document.addEventListener('livewire:load', () => {
                console.log('🌐 Livewire loaded');
                focusQuickCheckinInput();
            });

            Livewire.hook('message.processed', (message, component) => {
                focusQuickCheckinInput();
            });

            Livewire.on('tabChanged', function() {
                setTimeout(focusQuickCheckinInput, 300);
            });
        } else {
            document.addEventListener('DOMContentLoaded', () => {
                console.log('📄 DOM loaded');
                focusQuickCheckinInput();
            });
        }

        // تركيز كل ثانية (في overview فقط)
        setInterval(() => {
            const input = document.getElementById('member_code_input');
            const overview = document.getElementById('overview-display');
            const active = document.activeElement;
            const modal = document.querySelector('.modal.show');

            if (input && overview && !modal) {
                const inOtherImportantInput = active && active !== input &&
                    active.tagName === 'INPUT' &&
                    !active.hasAttribute('readonly');

                if (!inOtherImportantInput && active !== input) {
                    input.focus();
                }
            }
        }, 1000);

        // Toast listener
        window.addEventListener('show-toast', e => {
            showToast(e.detail.message, e.detail.type);
        });

        // Init
        if (typeof Livewire !== 'undefined') {
            document.addEventListener('livewire:load', () => {
                console.log('🌐 Livewire loaded');
                setTimeout(() => {
                    const components = window.Livewire.all();
                    console.log('📊 Components loaded:', components.length);
                    components.forEach(c => {
                        const data = c.get ? c.get('$data') : c.__instance?.data || {};
                        console.log('Component:', c.name || 'unknown', 'isGlobal:', data
                            .isGlobal);
                    });
                }, 1000);
            });
        }
    })();
</script>
