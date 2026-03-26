<?php

/**
 * Migration Example for Gym Payments Table
 *
 * استخدم هذا الملف كمرجع لإنشاء Migration جديدة
 *
 * الأمر: php artisan make:migration create_gym_payments_table
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // جدول الدفعات المتعددة
        Schema::create('gym_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id')->comment('رقم الفاتورة');
            $table->decimal('amount', 10, 2)->comment('المبلغ المدفوع');
            $table->enum('method', ['cash', 'visa', 'transfer', 'coupon'])
                  ->default('cash')
                  ->comment('طريقة الدفع');
            $table->string('reference', 100)->nullable()->comment('رقم المرجع');
            $table->text('notes')->nullable()->comment('ملاحظات');
            $table->timestamps();

            // Foreign key
            $table->foreign('transaction_id')
                  ->references('id')
                  ->on('sales_transactions')
                  ->onDelete('cascade');

            // Indexes for better performance
            $table->index('transaction_id');
            $table->index('method');
            $table->index('created_at');
        });

        // تحديث جدول استخدام الكوبونات (إن لم يكن موجوداً)
        if (!Schema::hasTable('gym_coupon_usages')) {
            Schema::create('gym_coupon_usages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('coupon_id')->comment('رقم الكوبون');
                $table->unsignedBigInteger('member_id')->comment('رقم العضو');
                $table->unsignedBigInteger('transaction_id')->nullable()->comment('رقم الفاتورة');
                $table->decimal('discount_amount', 10, 2)->default(0)->comment('قيمة الخصم');
                $table->timestamp('applied_at')->useCurrent()->comment('تاريخ التطبيق');
                $table->timestamps();

                // Foreign keys
                $table->foreign('coupon_id')
                      ->references('id')
                      ->on('coupons')
                      ->onDelete('cascade');

                $table->foreign('member_id')
                      ->references('id')
                      ->on('members')
                      ->onDelete('cascade');

                $table->foreign('transaction_id')
                      ->references('id')
                      ->on('sales_transactions')
                      ->onDelete('set null');

                // Indexes
                $table->index(['coupon_id', 'member_id']);
                $table->index('applied_at');
            });
        }

        // إضافة حقول جديدة لجدول الكوبونات (إن لم تكن موجودة)
        Schema::table('coupons', function (Blueprint $table) {
            if (!Schema::hasColumn('coupons', 'allow_with_offer')) {
                $table->boolean('allow_with_offer')->default(false)->comment('السماح بالاستخدام مع العروض');
            }
            if (!Schema::hasColumn('coupons', 'allow_multiple_use')) {
                $table->boolean('allow_multiple_use')->default(false)->comment('السماح بالاستخدام المتعدد');
            }
            if (!Schema::hasColumn('coupons', 'min_amount')) {
                $table->decimal('min_amount', 10, 2)->nullable()->comment('الحد الأدنى للمبلغ');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gym_payments');
        Schema::dropIfExists('gym_coupon_usages');

        Schema::table('coupons', function (Blueprint $table) {
            if (Schema::hasColumn('coupons', 'allow_with_offer')) {
                $table->dropColumn('allow_with_offer');
            }
            if (Schema::hasColumn('coupons', 'allow_multiple_use')) {
                $table->dropColumn('allow_multiple_use');
            }
            if (Schema::hasColumn('coupons', 'min_amount')) {
                $table->dropColumn('min_amount');
            }
        });
    }
};
