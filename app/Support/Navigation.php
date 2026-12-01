<?php

namespace App\Support;

use App\Support\GymPermissions as P;
use Illuminate\Support\Facades\Auth;

/**
 * IronDesk information architecture: sidebar groups → modules.
 * Each module maps to a dashboard tab and the permission that guards it.
 */
final class Navigation
{
    /** group key => [ar, en, icon, modules[ key => [ar, en, icon, permission, description_ar, description_en] ] ] */
    public const GROUPS = [
        'home' => ['الرئيسية', 'Home', 'ri-home-5-line', [
            'overview' => ['لوحة المؤشرات', 'KPI dashboard', 'ri-dashboard-3-line', P::DASHBOARD, 'نظرة شاملة على أداء الصالة', 'Live performance overview'],
            'checkin' => ['تسجيل الدخول السريع', 'Quick check-in', 'ri-qr-scan-2-line', P::ATTENDANCE, 'مسح باركود الأعضاء عند الدخول', 'Scan members at the door'],
        ]],
        'people' => ['الأعضاء', 'Members', 'ri-team-line', [
            'members' => ['إدارة الأعضاء', 'Members', 'ri-user-heart-line', P::MEMBERS, 'الملفات الشخصية والاشتراكات', 'Profiles & memberships'],
            'attendance' => ['سجل الحضور', 'Attendance', 'ri-calendar-check-line', P::ATTENDANCE, 'تتبع زيارات الأعضاء', 'Visit history & stats'],
        ]],
        'memberships' => ['العضويات', 'Memberships', 'ri-vip-crown-2-line', [
            'subscriptions' => ['خطط الاشتراك', 'Plans', 'ri-vip-crown-line', P::SUBSCRIPTIONS, 'الباقات والأسعار والمدد', 'Packages, prices & durations'],
            'offers_management' => ['العروض', 'Offers', 'ri-price-tag-3-line', P::SUBSCRIPTIONS, 'خصومات موسمية على الباقات', 'Seasonal plan discounts'],
            'coupons' => ['الكوبونات', 'Coupons', 'ri-coupon-3-line', P::SUBSCRIPTIONS, 'أكواد خصم للأعضاء', 'Member discount codes'],
        ]],
        'training' => ['التدريب', 'Training', 'ri-boxing-line', [
            'trainers' => ['المدربين', 'Trainers', 'ri-user-star-line', P::TRAINERS, 'فريق التدريب والعمولات', 'Coaching team & commissions'],
            'classes' => ['الحصص الجماعية', 'Classes', 'ri-calendar-event-line', P::TRAINERS, 'جدول الحصص الأسبوعي', 'Weekly class schedule'],
            'privateplan' => ['التدريب الخاص', 'Personal training', 'ri-run-line', P::TRAINERS, 'باقات الجلسات الخاصة', 'PT session packages'],
        ]],
        'finance' => ['المالية', 'Finance', 'ri-wallet-3-line', [
            'sales' => ['المبيعات', 'Sales / POS', 'ri-shopping-bag-3-line', P::FINANCE, 'بيع الاشتراكات والتدريب الخاص', 'Sell memberships & PT'],
            'payments' => ['الخزينة والمدفوعات', 'Treasury', 'ri-bank-card-line', P::FINANCE, 'المقبوضات اليومية', 'Daily cash-in'],
            'expenses' => ['المصروفات', 'Expenses', 'ri-money-dollar-box-line', P::FINANCE, 'المصروفات التشغيلية', 'Operating costs'],
        ]],
        'insights' => ['التحليلات', 'Insights', 'ri-pie-chart-2-line', [
            'reports' => ['التقارير', 'Reports', 'ri-file-chart-line', P::REPORTS, 'تقارير مالية وتشغيلية', 'Financial & operational reports'],
        ]],
    ];

    public static function ar(): bool
    {
        return app()->getLocale() === 'ar';
    }

    public static function label(array $item): string
    {
        return self::ar() ? $item[0] : $item[1];
    }

    /** Groups filtered to the modules the current user may open. */
    public static function forUser(): array
    {
        $user = Auth::user();
        $out = [];

        foreach (self::GROUPS as $key => [$ar, $en, $icon, $modules]) {
            $allowed = array_filter($modules, fn ($m) => $user && $user->can($m[3]));
            if ($allowed) {
                $out[$key] = ['label' => self::ar() ? $ar : $en, 'icon' => $icon, 'modules' => self::present($allowed)];
            }
        }

        return $out;
    }

    /** The group containing $tab, with its modules (for in-module feature cards). */
    public static function groupOf(?string $tab): ?array
    {
        foreach (self::forUser() as $key => $group) {
            if (isset($group['modules'][$tab])) {
                return $group + ['key' => $key];
            }
        }

        return null;
    }

    /** Flat tab => permission map. */
    public static function tabs(): array
    {
        $tabs = [];
        foreach (self::GROUPS as [, , , $modules]) {
            foreach ($modules as $key => $m) {
                $tabs[$key] = $m[3];
            }
        }

        return $tabs;
    }

    private static function present(array $modules): array
    {
        return array_map(fn ($m) => [
            'label' => self::ar() ? $m[0] : $m[1],
            'icon' => $m[2],
            'description' => self::ar() ? $m[4] : $m[5],
        ], $modules);
    }
}
