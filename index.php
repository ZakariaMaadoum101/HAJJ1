<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رحلتك للحج تبدأ هنا</title>
    <!-- تضمين مكتبة Tailwind CSS من CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Amiri', serif;
            background-color: #f7f7f7;
        }
        .hero-bg {
            position: relative;
            height: 80vh;
            overflow: hidden;
        }
        .hero-bg .slider-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }
        .hero-bg .slider-image.active {
            opacity: 1;
        }
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card-animation {
            animation: fadeIn 1s ease-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <!-- قسم العنوان الرئيسي (Hero Section) مع معرض الصور التلقائي -->
    <header class="hero-bg text-white">
        <!-- صور معرض الصور (Slider) -->
        <!-- تذكر أن تضع صورك الخاصة في مجلد images وتسميها hero1.jpg, hero2.jpg, hero3.jpg -->
        <img src="images/hero1.jpg" alt="صورة الكعبة المشرفة" class="slider-image active">
        <img src="images/hero2.jpg" alt="صورة الحجاج" class="slider-image">
        <img src="images/hero3.jpg" alt="صورة جبل عرفات" class="slider-image">
        
        <div class="hero-overlay">
            <div class="p-8 rounded-lg text-center card-animation">
                <h1 class="text-4xl md:text-6xl font-bold mb-4">رحلتك الإيمانية إلى الحج تبدأ من هنا</h1>
                <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8">
                    نقدم لك دليلاً شاملاً ونساعدك في التخطيط لرحلة حج ميسرة ومباركة.
                </p>
                <a href="#form-section" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-8 rounded-full transition duration-300 shadow-lg">
                    سجل بياناتك الآن
                </a>
            </div>
        </div>
    </header>

    <!-- قسم المحتوى التوضيحي -->
    <main class="container mx-auto py-16 px-4">
        <section class="mb-16 card-animation">
            <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">ما الذي نقدمه؟</h2>
            <div class="grid md:grid-cols-3 gap-8 text-center">
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300">
                    <!-- تم تصغير حجم الأيقونة هنا -->
                    <img src="images/icon-guide.png" alt="أيقونة دليل" class="w-20 h-20 mx-auto mb-4">
                    <h3 class="text-xl font-semibold mb-2">دليل شامل للمناسك</h3>
                    <p class="text-gray-600">شرح تفصيلي لجميع خطوات الحج، من الإحرام وحتى طواف الوداع.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300">
                    <!-- تم تصغير حجم الأيقونة هنا -->
                    <img src="images/icon-tips.png" alt="أيقونة نصائح" class="w-20 h-20 mx-auto mb-4">
                    <h3 class="text-xl font-semibold mb-2">نصائح وإرشادات مهمة</h3>
                    <p class="text-gray-600">كل ما تحتاج معرفته عن الاستعدادات الصحية، التأشيرات، وغيرها.</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition duration-300">
                    <!-- تم تصغير حجم الأيقونة هنا -->
                    <img src="images/icon-experience.png" alt="أيقونة تجربة" class="w-20 h-20 mx-auto mb-4">
                    <h3 class="text-xl font-semibold mb-2">تجارب حجاج سابقين</h3>
                    <p class="text-gray-600">اقرأ قصصاً ملهمة ونصائح قيمة من الذين قاموا بهذه الرحلة المباركة.</p>
                </div>
            </div>
        </section>

        <!-- قسم المقالات الجديدة -->
        <section class="mb-16 card-animation">
            <h2 class="text-3xl font-bold text-center mb-10 text-gray-800">أحدث المقالات</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <!-- المقال الأول -->
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
                    <!-- تم تصغير حجم صورة المقال هنا -->
                    <img src="images/article1.jpg" alt="صورة مقال عن مناسك الحج" class="w-full h-32 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">شرح تفصيلي لمناسك الحج خطوة بخطوة</h3>
                        <p class="text-gray-600 text-sm">تعرف على أهم المناسك والأركان الواجبة والمستحبة في رحلة الحج المباركة...</p>
                        <a href="#" class="mt-4 inline-block text-amber-500 hover:underline">اقرأ المزيد</a>
                    </div>
                </div>
                <!-- المقال الثاني -->
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
                    <!-- تم تصغير حجم صورة المقال هنا -->
                    <img src="images/article2.jpg" alt="صورة مقال عن الاستعداد الروحي للحج" class="w-full h-32 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">كيف تستعد روحياً لرحلة الحج؟</h3>
                        <p class="text-gray-600 text-sm">نصائح وإرشادات لتقوية الجانب الروحي والقلبي قبل أداء فريضة الحج...</p>
                        <a href="#" class="mt-4 inline-block text-amber-500 hover:underline">اقرأ المزيد</a>
                    </div>
                </div>
                <!-- المقال الثالث -->
                <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition duration-300 overflow-hidden">
                    <!-- تم تصغير حجم صورة المقال هنا -->
                    <img src="images/article3.jpg" alt="صورة مقال عن نصائح صحية للحجاج" class="w-full h-32 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">نصائح صحية ضرورية لكل حاج</h3>
                        <p class="text-gray-600 text-sm">دليل شامل للعناية بصحتك الجسدية والنفسية أثناء أداء مناسك الحج...</p>
                        <a href="#" class="mt-4 inline-block text-amber-500 hover:underline">اقرأ المزيد</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- قسم النموذج (Form Section) -->
        <section id="form-section" class="bg-white p-8 md:p-12 rounded-lg shadow-2xl max-w-3xl mx-auto card-animation">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">املأ بياناتك للتخطيط لرحلة حج ميسرة</h2>
            
            <form action="process_form.php" method="POST" class="space-y-6">
                <div>
                    <label for="full-name" class="block text-gray-700 font-semibold mb-2">الاسم الكامل</label>
                    <input type="text" id="full-name" name="full-name" placeholder="أدخل اسمك الكامل" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300">
                </div>
                <div>
                    <label for="email" class="block text-gray-700 font-semibold mb-2">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" placeholder="example@domain.com" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300">
                </div>
                <div>
                    <label for="phone" class="block text-gray-700 font-semibold mb-2">رقم الهاتف</label>
                    <input type="tel" id="phone" name="phone" placeholder="أدخل رقم هاتفك" required
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300">
                </div>
                <div>
                    <label for="hajj-type" class="block text-gray-700 font-semibold mb-2">نوع الحج</label>
                    <select id="hajj-type" name="hajj-type" required
                            class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300">
                        <option value="">اختر نوع الحج...</option>
                        <option value="ifrad">حج الإفراد</option>
                        <option value="qiran">حج القران</option>
                        <option value="tamattu">حج التمتع</option>
                    </select>
                </div>
                <div>
                    <label for="companions" class="block text-gray-700 font-semibold mb-2">عدد المرافقين</label>
                    <input type="number" id="companions" name="companions" min="0" value="0"
                           class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300">
                </div>
                <div>
                    <label for="notes" class="block text-gray-700 font-semibold mb-2">ملاحظات أو استفسارات إضافية (اختياري)</label>
                    <textarea id="notes" name="notes" rows="4" placeholder="اكتب ملاحظاتك هنا..."
                              class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-amber-500 transition duration-300"></textarea>
                </div>
                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 rounded-lg transition duration-300 shadow-md">
                    إرسال البيانات
                </button>
            </form>
        </section>
    </main>

    <!-- تذييل الصفحة (Footer) -->
    <footer class="bg-gray-800 text-white text-center p-6 mt-16">
        <p>&copy; 2024 جميع الحقوق محفوظة لموقع الحج.</p>
    </footer>

    <!-- سكربت معرض الصور (Slider) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const images = document.querySelectorAll('.slider-image');
            let currentImage = 0;

            function changeImage() {
                images[currentImage].classList.remove('active');
                currentImage = (currentImage + 1) % images.length;
                images[currentImage].classList.add('active');
            }

            // تغيير الصورة كل 5 ثواني
            setInterval(changeImage, 3000);
        });
    </script>
</body>
</html>
