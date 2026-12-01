<?php

namespace App\Support;

/** Single source of truth for IronDesk module permissions. */
final class GymPermissions
{
    public const DASHBOARD = 'Dashboard';
    public const MEMBERS = 'members-manage';
    public const SUBSCRIPTIONS = 'subscriptions-manage';
    public const ATTENDANCE = 'attendance-manage';
    public const TRAINERS = 'trainers-manage';
    public const FINANCE = 'finance-manage';
    public const REPORTS = 'reports-view';
    public const SETTINGS = 'settings';

    public const SUPER_ROLE = 'owner';

    /** Dashboard tab key => required permission. */
    public const TABS = [
        'overview' => self::ATTENDANCE,
        'members' => self::MEMBERS,
        'sales' => self::FINANCE,
        'subscriptions' => self::SUBSCRIPTIONS,
        'privateplan' => self::TRAINERS,
        'classes' => self::TRAINERS,
        'trainers' => self::TRAINERS,
        'attendance' => self::ATTENDANCE,
        'offers_management' => self::SUBSCRIPTIONS,
        'coupons' => self::SUBSCRIPTIONS,
        'payments' => self::FINANCE,
        'expenses' => self::FINANCE,
        'reports' => self::REPORTS,
    ];

    /** Seed data: name => [en, ar]. */
    public const DEFINITIONS = [
        self::MEMBERS => ['Members', 'الأعضاء'],
        self::SUBSCRIPTIONS => ['Subscriptions, offers & coupons', 'الاشتراكات والعروض والكوبونات'],
        self::ATTENDANCE => ['Attendance & check-in', 'الحضور وتسجيل الدخول'],
        self::TRAINERS => ['Trainers, classes & PT', 'المدربين والحصص والتدريب الخاص'],
        self::FINANCE => ['Sales, payments & expenses', 'المبيعات والمدفوعات والمصروفات'],
        self::REPORTS => ['Reports', 'التقارير'],
    ];
}
