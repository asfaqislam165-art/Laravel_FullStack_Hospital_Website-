<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Services - MediCare Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- FontAwesome Icons for Medical Departments -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes mcSrvRise {
            0% {
                opacity: 0;
                transform: translateY(16px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-srv-header {
            animation: mcSrvRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-srv-card {
            position: relative;
            animation: mcSrvRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-srv-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
            transform: skewX(-20deg);
            transition: left 0.7s ease;
            pointer-events: none;
        }

        .mc-srv-card:hover::after {
            left: 145%;
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-srv-header,
            .mc-srv-card,
            .mc-srv-card::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 overflow-x-clip">

    @include('layouts.navigation')

    <!-- Hero Header -->
    <div class="mc-srv-header bg-teal-800 text-white py-10 sm:py-14 text-center px-3 sm:px-4">
        <h1 class="text-2xl sm:text-4xl font-extrabold mb-3 text-blue-500 leading-snug">Our Specialized Medical Services</h1>
        <p class="text-xs sm:text-base max-w-xl mx-auto px-2 sm:px-4 leading-relaxed">
            Comprehensive healthcare across 12 specialized departments staffed by certified senior consultants.
        </p>
    </div>

    <!-- 12 Medical Departments Grid -->
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-10 sm:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-8">
            
            <!-- 1. Eye Care (Ophthalmology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Ophthalmology (Eyes)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Laser vision correction, cataract surgery, glaucoma management, and routine eye exams.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 2. Brain & Nerve (Neurology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Neurology (Brain)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Treatment for stroke, migraine, epilepsy, memory disorders, and nerve damage.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 3. Skin Care (Dermatology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-hand-dots"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Dermatology (Skin)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Advanced clinical dermatology, acne therapy, eczema care, laser treatment, and cosmetic care.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 4. Heart Health (Cardiology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Cardiology (Heart)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        ECG, echocardiograms, blood pressure management, and comprehensive cardiac rehabilitation.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 5. Bones & Joints (Orthopedics) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-bone"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Orthopedics (Bones)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Fracture management, joint replacement consults, spine care, and sports trauma therapy.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 6. Dental & Mouth (Dentistry) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-tooth"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Dentistry (Teeth)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Root canals, teeth cleaning, orthodontics, fillings, and dental restoration.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 7. Child Care (Pediatrics) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-baby"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Pediatrics (Children)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Newborn screening, childhood vaccinations, growth tracking, and pediatric illness management.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 8. Ear, Nose & Throat (ENT) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-ear-listen"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">ENT (Ear, Nose, Throat)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Sinus treatment, hearing tests, voice therapy, and chronic throat infection management.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 9. Women's Health (Gynecology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-person-breastfeeding"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Gynecology</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Prenatal care, routine gynecological wellness, fertility consultations, and hormonal balance.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 10. Digestive Care (Gastroenterology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-stomach"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Gastroenterology</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Acid reflux, liver health, endoscopy screening, and chronic stomach disorder care.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 11. Kidney & Urinary (Urology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-fill-drip"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Urology (Kidney)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Kidney stone therapy, urinary tract infections, and specialized urological surgical care.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

            <!-- 12. Chest & Lungs (Pulmonology) -->
            <div class="mc-srv-card bg-white rounded-xl p-5 sm:p-6 shadow-md border border-gray-100 hover:shadow-xl hover:-translate-y-1 transition duration-300 flex flex-col justify-between min-w-0">
                <div class="min-w-0">
                    <div class="w-12 h-12 sm:w-14 sm:h-14 bg-teal-100 text-teal-600 rounded-lg flex items-center justify-center text-xl sm:text-2xl mb-4">
                        <i class="fa-solid fa-lungs"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Pulmonology (Lungs)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Asthma management, bronchitis, lung function testing, and respiratory rehabilitation.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-xs sm:text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    <span>Book Visit</span> <span class="group-hover:translate-x-1 transition-transform">→</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Call to Action Banner -->
    <div class="mc-srv-header bg-teal-50 border-t border-teal-100 py-10 sm:py-12 px-3 sm:px-4 text-center">
        <h2 class="text-xl sm:text-2xl font-bold text-teal-800 mb-3">Need Immediate Consultation?</h2>
        <p class="text-xs sm:text-base text-gray-600 max-w-xl mx-auto mb-6 leading-relaxed">Book an online slot with our expert doctors today.</p>
        <a href="{{ route('appointment') }}" class="inline-block bg-teal-600 text-white font-semibold px-6 sm:px-8 py-3 rounded-lg shadow hover:bg-teal-700 hover:-translate-y-0.5 transition text-xs sm:text-base">Book Doctor Appointment</a>
    </div>

</body>
</html>