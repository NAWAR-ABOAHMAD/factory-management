# نظام إدارة المصانع - Factory Management System

نظام شامل لإدارة المصانع مبني على Laravel مع Inertia.js و React و Filament.

## المميزات

- ✅ إدارة المواد الخام مع نظام تنبيهات للمخزون المنخفض
- ✅ إدارة المنتجات وربطها بالمواد المطلوبة
- ✅ تخطيط وتتبع الإنتاج عبر المحطات المختلفة
- ✅ إدارة الموردين والطلبات
- ✅ نظام صلاحيات متقدم باستخدام Spatie Permissions
- ✅ لوحة تحكم Filament للمديرين
- ✅ واجهة مستخدم حديثة باستخدام React و Tailwind CSS
- ✅ REST API كاملة

## التقنيات المستخدمة

- **Backend**: Laravel 12
- **Frontend**: React + Inertia.js
- **Admin Panel**: Filament 3
- **Permissions**: Spatie Laravel Permission
- **Styling**: Tailwind CSS 4
- **Database**: MySQL

## متطلبات التشغيل

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL >= 8.0
- NPM أو Yarn

## التثبيت

1. **استنساخ المشروع**
```bash
cd factory-management
```

2. **تثبيت الحزم**
```bash
composer install
npm install
```

3. **إعداد البيئة**
```bash
cp .env.example .env
php artisan key:generate
```

4. **تكوين قاعدة البيانات**
قم بتحديث ملف `.env` بإعدادات قاعدة البيانات:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=factory_management
DB_USERNAME=root
DB_PASSWORD=
```

5. **تشغيل Migrations و Seeders**
```bash
php artisan migrate
php artisan db:seed
```

6. **بناء الأصول**
```bash
npm run build
# أو للتطوير
npm run dev
```

7. **تشغيل الخادم**
```bash
php artisan serve
```

## الحسابات الافتراضية

بعد تشغيل Seeders، يمكنك تسجيل الدخول باستخدام:

- **البريد الإلكتروني**: admin@factory.com
- **كلمة المرور**: password
- **الدور**: مدير المصنع (صلاحيات كاملة)

## الأدوار والصلاحيات

النظام يحتوي على 4 أدوار رئيسية:

1. **مدير المصنع**: صلاحيات كاملة على جميع الوحدات
2. **موظف المخزن**: إدارة المواد الخام والطلبات
3. **موظف الإنتاج**: إدارة الإنتاج والمنتجات
4. **مراقب التقارير**: عرض التقارير فقط

## المسارات الرئيسية

### الواجهة الأمامية (Inertia/React)
- `/dashboard` - لوحة التحكم
- `/raw-materials` - المواد الخام
- `/products` - المنتجات
- `/production/plan` - تخطيط الإنتاج
- `/production/track` - تتبع الإنتاج
- `/orders` - الطلبات

### لوحة التحكم (Filament)
- `/admin` - لوحة تحكم Filament

### API
- `/api/raw-materials` - API للمواد الخام
- `/api/products` - API للمنتجات
- `/api/production` - API للإنتاج

## البنية الأساسية

### Models
- `RawMaterial` - المواد الخام
- `RawMaterialMovement` - حركات المواد الخام
- `Product` - المنتجات
- `ProductMaterial` - علاقة المنتجات بالمواد
- `ProductionTrack` - تتبع الإنتاج
- `ProductMovement` - حركات المنتجات
- `Supplier` - الموردون
- `RawMaterialOrder` - طلبات المواد الخام
- `RawMaterialOrderItem` - عناصر الطلبات

### Controllers
- `DashboardController` - لوحة التحكم
- `RawMaterialController` - إدارة المواد الخام
- `ProductController` - إدارة المنتجات
- `ProductionController` - إدارة الإنتاج
- `OrderController` - إدارة الطلبات

### Filament Resources
- `RawMaterialResource`
- `RawMaterialMovementResource`
- `ProductResource`
- `SupplierResource`
- `RawMaterialOrderResource`

## الميزات الرئيسية

### 1. إدارة المواد الخام
- عرض جميع المواد الخام
- إضافة مواد جديدة
- تعديل الكميات
- نظام تنبيهات للمخزون المنخفض
- سجل حركة كامل

### 2. إدارة الإنتاج
- إنشاء خطط إنتاج
- حساب المواد المطلوبة تلقائياً
- خصم المواد من المخزون
- تتبع مراحل الإنتاج (التجميع، التشطيب، التغليف)

### 3. إدارة الطلبات
- إنشاء طلبات مواد خام
- ربط الطلبات بالموردين
- متابعة حالة الطلب
- إضافة المواد للمخزون عند الاستلام

### 4. التقارير
- تقارير المخزون
- تقارير الإنتاج
- تقارير الطلبات
- تحليلات متقدمة

## التطوير

### تشغيل في وضع التطوير
```bash
# Terminal 1: Laravel Server
php artisan serve

# Terminal 2: Vite Dev Server
npm run dev
```

### بناء للإنتاج
```bash
npm run build
php artisan optimize
```

## المساهمة

1. Fork المشروع
2. إنشاء فرع للميزة (`git checkout -b feature/AmazingFeature`)
3. Commit التغييرات (`git commit -m 'Add some AmazingFeature'`)
4. Push للفرع (`git push origin feature/AmazingFeature`)
5. فتح Pull Request

## الترخيص

هذا المشروع مفتوح المصدر ومتاح للاستخدام الحر.

## الدعم

للأسئلة والدعم، يرجى فتح Issue في المستودع.
# factory-management
