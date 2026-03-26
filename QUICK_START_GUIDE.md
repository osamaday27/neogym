# دليل البدء السريع - شاشة إنشاء الاشتراكات المطورة

## 🚀 البدء السريع

### الخطوات الأساسية:

#### 1. تحديث قاعدة البيانات (إن لزم الأمر)

قم بتشغيل Migration إذا لم يكن لديك جداول الدفعات:

```bash
php artisan make:migration create_gym_payments_table
```

في ملف Migration:

```php
public function up()
{
    Schema::create('gym_payments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('transaction_id');
        $table->decimal('amount', 10, 2);
        $table->enum('method', ['cash', 'visa', 'transfer', 'coupon']);
        $table->string('reference')->nullable();
        $table->text('notes')->nullable();
        $table->timestamps();

        $table->foreign('transaction_id')
              ->references('id')
              ->on('sales_transactions')
              ->onDelete('cascade');
    });
}
```

ثم:
```bash
php artisan migrate
```

#### 2. التأكد من وجود RemixIcon

تأكد من وجود RemixIcon في ملف Layout الرئيسي:

```html
<!-- في head -->
<link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">
```

#### 3. التأكد من Bootstrap و Livewire

```html
<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Livewire -->
@livewireStyles
@livewireScripts
```

#### 4. مسح الـ Cache

```bash
php artisan view:clear
php artisan cache:clear
php artisan config:clear
```

---

## 📋 الميزات الأساسية

### 🔍 البحث المتقدم
- ابحث بالاسم، الكود، الهاتف، أو البريد الإلكتروني
- نتائج فورية أثناء الكتابة

### 💰 الدفعات المتعددة
1. فعّل زر "تفعيل دفعات متعددة"
2. أضف دفعات بطرق مختلفة
3. النظام يحسب الإجمالي تلقائياً

### 🎟️ الكوبونات الذكية
- أدخل الكود واضغط "تطبيق"
- النظام يتحقق من الصلاحية تلقائياً
- لا يمكن استخدام نفس الكوبون مرتين

### 🔄 التمديد التلقائي
- عند اختيار عضو لديه اشتراك نشط
- يظهر تنبيه تلقائي
- اختر "تمديد الاشتراك" لإضافة أيام جديدة

---

## ⚠️ نصائح مهمة

### ✅ افعل:
- تحقق من المعلومات في المعاينة قبل الحفظ
- استخدم الدفعات المتعددة للمرونة
- راجع تفاصيل العضو قبل إنشاء الاشتراك

### ❌ لا تفعل:
- لا تضع مبلغ مدفوع أكبر من الإجمالي
- لا تحاول استخدام كوبون منتهي
- لا تنسى طباعة الفاتورة للعضو

---

## 🐛 حل المشاكل الشائعة

### المشكلة: نتائج البحث لا تظهر
**الحل:** تأكد من:
- وجود أعضاء في قاعدة البيانات
- كتابة حرفين على الأقل في البحث
- عدم وجود أخطاء في Console

### المشكلة: الكوبون لا يُطبق
**الحل:** تحقق من:
- صلاحية الكوبون
- أن المبلغ أكبر من الحد الأدنى
- عدم استخدام الكوبون سابقاً

### المشكلة: خطأ عند الحفظ
**الحل:**
1. تحقق من `storage/logs/laravel.log`
2. تأكد من ملء جميع الحقول الإلزامية
3. تحقق من صلاحيات قاعدة البيانات

---

## 📞 الدعم

للمزيد من التفاصيل، راجع:
- 📄 [SUBSCRIPTION_IMPROVEMENTS.md](./SUBSCRIPTION_IMPROVEMENTS.md) - التوثيق الكامل

---

**نتمنى لك تجربة رائعة! 🎉**
