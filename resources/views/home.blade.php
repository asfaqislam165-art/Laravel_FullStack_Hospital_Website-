<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare Clinic</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @keyframes mcHomeRise {
            0% {
                opacity: 0;
                transform: translateY(18px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .mc-home-rise {
            animation: mcHomeRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-home-card {
            position: relative;
            animation: mcHomeRise 0.65s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .mc-home-card::after {
            content: "";
            position: absolute;
            top: 0;
            left: -120%;
            width: 50%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
            transform: skewX(-20deg);
            transition: left 0.7s ease;
            pointer-events: none;
        }

        .mc-home-card:hover::after {
            left: 145%;
        }

        @media (prefers-reduced-motion: reduce) {
            .mc-home-rise,
            .mc-home-card,
            .mc-home-card::after {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-gray-50 via-gray-100 to-teal-50/20 text-gray-800 min-h-screen flex flex-col overflow-x-clip">
    @include('layouts.navigation')
     <br>
    <!-- Hero Section -->
    <section class="mc-home-rise overflow-hidden bg-white border-b border-gray-100 sm:grid sm:grid-cols-2 sm:items-center min-w-0">
        <div class="p-5 sm:p-8 md:p-12 lg:px-16 lg:py-24 space-y-4 sm:space-y-6 min-w-0">
            <div class="mx-auto max-w-xl text-center sm:text-left">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-teal-50 text-teal-700 text-xs font-semibold uppercase tracking-wider mb-3 sm:mb-4 border border-teal-100">
                    <span class="w-2 h-2 rounded-full bg-teal-500 animate-pulse"></span>
                    24/7 Healthcare Services
                </span>
                
                <h2 class="text-2xl sm:text-3xl font-extrabold text-teal-600 md:text-4xl tracking-tight leading-tight">
                    Your Health <i class="fa-solid fa-person text-teal-500"></i> Our Priority <i class="fa-solid fa-hand-holding-heart text-rose-500"></i>
                </h2>

                <p class="hidden text-gray-600 md:mt-4 md:block text-base sm:text-lg leading-relaxed text-left">
                    We provide a wide range of medical services to meet your healthcare needs. From general consultations to specialized treatments, our dedicated medical team is here to support you at every stage of your health journey.
                </p>

                <div class="mt-5 sm:mt-6 md:mt-8">
                    <a href="{{ route('appointment') }}" class="inline-flex items-center justify-center gap-2 px-6 sm:px-8 py-3 sm:py-3.5 bg-gradient-to-r from-teal-700 to-emerald-600 text-white font-bold rounded-xl shadow-lg shadow-teal-500/30 hover:from-teal-800 hover:to-emerald-700 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 text-sm sm:text-base">
                        <i class="fa-solid fa-calendar-check"></i> Book Appointment
                    </a>
                </div>
            </div>
        </div>

        <div class="relative h-56 sm:h-full w-full overflow-hidden min-w-0">
            <img
                alt="MediCare Clinic"
                src="Home-one/1.avif"
                class="h-full w-full object-cover shadow-lg transition-transform duration-500 hover:scale-105"
            />
        </div>
    </section><br>
    <br><br>
    <!-- "We Are" Features Section -->
    <div class="py-12 sm:py-16 bg-gray-50/50">
        <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
            <div class="mc-home-rise mx-auto max-w-2xl text-center space-y-3">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-teal-600 tracking-tight">We Are</h2>
                <p class="text-xs sm:text-lg text-gray-600 leading-relaxed">
                    We provide a wide range of medical services to meet your healthcare needs. From general consultations to specialized treatments, our dedicated medical team is here to support you at every stage of your health journey.
                </p>
            </div>

            <div class="mt-8 sm:mt-12 grid grid-cols-1 gap-5 sm:gap-6 sm:grid-cols-2 md:grid-cols-4">
                
                <!-- Card 1 -->
                <div class="mc-home-card rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 min-w-0">
                    <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl mb-4 shadow-inner">
                        <i class="fa-solid fa-notes-medical"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900">Featured Doctors</h3>
                    <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Lightning-quick load times optimized for every device
                    </p>
                </div>

                <!-- Card 2 -->
                <div class="mc-home-card rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 min-w-0">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl mb-4 shadow-inner">
                        <i class="fa-solid fa-industry"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900">Our Facilities</h3>
                    <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Enterprise-grade security built into every layer
                    </p>
                </div>

                <!-- Card 3 -->
                <div class="mc-home-card rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 min-w-0">
                    <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl mb-4 shadow-inner">
                        <i class="fa-solid fa-bed"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900">Patient Testimonials</h3>
                    <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Adapt every aspect to match your brand and needs
                    </p>
                </div>

                <!-- Card 4 -->
                <div class="mc-home-card rounded-2xl border border-gray-100 bg-white p-5 sm:p-6 shadow-xl hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 min-w-0">
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl mb-4 shadow-inner">
                        <i class="fa-solid fa-ranking-star"></i>
                    </div>
                    <h3 class="text-base sm:text-lg font-bold text-gray-900">Why Choose Us</h3>
                    <p class="mt-2 text-xs sm:text-sm text-gray-600 leading-relaxed">
                        Experienced medical professionals, modern technology, & patient-centered care to deliver reliable healthcare services.
                    </p>
                </div>
            </div>
        </div>
    </div> 

    <!-- Hero Header for Services -->
    <div class="mc-home-rise bg-gradient-to-r from-teal-900 via-teal-800 to-emerald-900 text-white py-12 sm:py-16 text-center shadow-lg">
        <div class="max-w-4xl mx-auto px-3 sm:px-4 space-y-3">
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-white">Our Specialized Medical Services</h1>
            <p class="text-xs sm:text-base text-white max-w-xl mx-auto leading-relaxed">
                Comprehensive healthcare across 12 specialized departments staffed by certified senior consultants.
            </p>
        </div>
    </div>

    <!-- 12 Medical Departments Grid -->
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 sm:gap-8">
            
            <!-- 1. Eye Care (Ophthalmology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-eye"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Ophthalmology (Eyes)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Laser vision correction, cataract surgery, glaucoma management, and routine eye exams.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 2. Brain & Nerve (Neurology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Neurology (Brain)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Treatment for stroke, migraine, epilepsy, memory disorders, and nerve damage.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 3. Skin Care (Dermatology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-hand-dots"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Dermatology (Skin)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Advanced clinical dermatology, acne therapy, eczema care, laser treatment, and cosmetic care.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 4. Heart Health (Cardiology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-heart-pulse"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Cardiology (Heart)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        ECG, echocardiograms, blood pressure management, and comprehensive cardiac rehabilitation.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 5. Bones & Joints (Orthopedics) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-bone"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-800 mb-2 break-words">Orthopedics (Bones)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Fracture management, joint replacement consults, spine care, and sports trauma therapy.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 6. Dental & Mouth (Dentistry) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-tooth"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Dentistry (Teeth)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Root canals, teeth cleaning, orthodontics, fillings, and dental restoration.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 7. Child Care (Pediatrics) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-baby"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Pediatrics (Children)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Newborn screening, childhood vaccinations, growth tracking, and pediatric illness management.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 8. Ear, Nose & Throat (ENT) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-ear-listen"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">ENT (Ear, Nose, Throat)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Sinus treatment, hearing tests, voice therapy, and chronic throat infection management.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 9. Women's Health (Gynecology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-person-breastfeeding"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Gynecology</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Prenatal care, routine gynecological wellness, fertility consultations, and hormonal balance.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 10. Digestive Care (Gastroenterology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-stomach"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Gastroenterology</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Acid reflux, liver health, endoscopy screening, and chronic stomach disorder care.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 11. Kidney & Urinary (Urology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-fill-drip"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Urology (Kidney)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Kidney stone therapy, urinary tract infections, and specialized urological surgical care.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

            <!-- 12. Chest & Lungs (Pulmonology) -->
            <div class="mc-home-card bg-white rounded-2xl p-5 sm:p-6 shadow-xl border border-gray-100 hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col justify-between min-w-0">
                <div>
                    <div class="w-14 h-14 bg-teal-50 text-teal-600 rounded-xl flex items-center justify-center text-2xl mb-4 shadow-inner">
                        <i class="fa-solid fa-lungs"></i>
                    </div>
                    <h3 class="text-lg sm:text-xl font-bold text-gray-900 mb-2 break-words">Pulmonology (Lungs)</h3>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed mb-4 break-words">
                        Asthma management, bronchitis, lung function testing, and respiratory rehabilitation.
                    </p>
                </div>
                <a href="{{ route('appointment') }}" class="text-sm font-semibold text-teal-600 hover:text-teal-800 inline-flex items-center gap-1 group">
                    Book Visit <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                </a>
            </div>

        </div>
    </div>

    <!-- Call to Action Banner -->
    <div class="mc-home-rise bg-gradient-to-r from-teal-50 via-emerald-50 to-teal-50 border-y border-teal-100/60 py-10 sm:py-12 text-center">
        <div class="max-w-2xl mx-auto px-3 sm:px-4 space-y-4">
            <h2 class="text-xl sm:text-3xl font-bold text-teal-900">Need Immediate Consultation?</h2>
            <p class="text-gray-600 text-xs sm:text-base">Book an online slot with our expert doctors today.</p>
            <div>
                <a href="{{ route('appointment') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-teal-700 to-emerald-600 text-white font-semibold px-6 sm:px-8 py-3 sm:py-3.5 rounded-xl shadow-lg shadow-teal-500/30 hover:from-teal-800 hover:to-emerald-700 transform hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200 text-sm sm:text-base">
                    <i class="fa-solid fa-calendar-check"></i> Book Doctor Appointment
                </a>
            </div>
        </div>
    </div>

    <!-- Footer Section -->
    <div class="mc-home-rise w-full bg-base-200 border-t border-gray-200 mt-auto">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <footer class="footer sm:footer-horizontal text-base-content py-10 sm:py-12 px-2 sm:px-0 gap-8">
                <aside class="space-y-3 min-w-0">
                    <svg
                        width="46"
                        height="46"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        class="fill-current text-teal-600">
                        <path
                            d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path>
                    </svg>
                    <p class="text-lg sm:text-xl font-bold text-teal-600">
                        MediCare Clinic
                    </p>
                    <p class="text-xs sm:text-sm text-gray-500">Providing reliable tech since 2026</p>
                </aside>

                <nav class="space-y-2 min-w-0">
                    <h6 class="footer-title text-gray-900 font-bold"><i class="fa-brands fa-renren mr-1"></i> Social Media</h6>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-square-facebook text-blue-600"></i> Facebook</a>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-youtube text-red-600"></i> Youtube</a>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-x-twitter"></i> X</a>
                    <a class="link link-hover flex items-center gap-2 transition-transform duration-200 hover:translate-x-1"><i class="fa-brands fa-square-instagram text-pink-600"></i> Instagram</a>
                </nav>

                <nav class="space-y-2 min-w-0">
                    <h6 class="footer-title text-gray-900 font-bold"><i class="fa-regular fa-eye mr-1"></i> See</h6>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">About us <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">Contact <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">Jobs <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                    <a class="link link-hover flex items-center gap-1 transition-transform duration-200 hover:translate-x-1">Press kit <i class="fa-solid fa-arrow-right-long text-xs"></i></a>
                </nav>

                <nav class="space-y-2 min-w-0">
                    <h6 class="footer-title text-gray-900 font-bold">Legal</h6>
                    <a class="link link-hover transition-transform duration-200 hover:translate-x-1">Terms of use</a>
                    <a class="link link-hover transition-transform duration-200 hover:translate-x-1">Privacy policy</a>
                    <a class="link link-hover transition-transform duration-200 hover:translate-x-1">Cookie policy</a>
                </nav>
            </footer>
        </div>

        <!-- Copyright Sub-Footer -->
        <div class="bg-neutral text-neutral-content py-5 sm:py-6">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                <aside class="flex flex-col sm:flex-row items-center gap-2 sm:gap-3 min-w-0">
                    <svg
                        width="28"
                        height="28"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        class="fill-current text-teal-400 shrink-0">
                        <path
                            d="M22.672 15.226l-2.432.811.841 2.515c.33 1.019-.209 2.127-1.23 2.456-1.15.325-2.148-.321-2.463-1.226l-.84-2.518-5.013 1.677.84 2.517c.391 1.203-.434 2.542-1.831 2.542-.88 0-1.601-.564-1.86-1.314l-.842-2.516-2.431.809c-1.135.328-2.145-.317-2.463-1.229-.329-1.018.211-2.127 1.231-2.456l2.432-.809-1.621-4.823-2.432.808c-1.355.384-2.558-.59-2.558-1.839 0-.817.509-1.582 1.327-1.846l2.433-.809-.842-2.515c-.33-1.02.211-2.129 1.232-2.458 1.02-.329 2.13.209 2.461 1.229l.842 2.515 5.011-1.677-.839-2.517c-.403-1.238.484-2.553 1.843-2.553.819 0 1.585.509 1.85 1.326l.841 2.517 2.431-.81c1.02-.33 2.131.211 2.461 1.229.332 1.018-.21 2.126-1.23 2.456l-2.433.809 1.622 4.823 2.433-.809c1.242-.401 2.557.484 2.557 1.838 0 .819-.51 1.583-1.328 1.847m-8.992-6.428l-5.01 1.675 1.619 4.828 5.011-1.674-1.62-4.829z"></path>
                    </svg>
                    <p class="text-xs sm:text-sm break-words">Copyright © Mahin IT & Software Limited - All right reserved</p>
                </aside>

                <nav class="flex items-center gap-4 shrink-0">
                    <a class="hover:text-teal-400 transition-transform duration-200 hover:-translate-y-0.5">
                        <svg aria-label="Twitter" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="fill-current">
                            <path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"></path>
                        </svg>
                    </a>
                    <a class="hover:text-teal-400 transition-transform duration-200 hover:-translate-y-0.5">
                        <svg aria-label="YouTube" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="fill-current">
                            <path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"></path>
                        </svg>
                    </a>
                    <a class="hover:text-teal-400 transition-transform duration-200 hover:-translate-y-0.5">
                        <svg aria-label="Facebook" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" class="fill-current">
                            <path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"></path>
                        </svg>
                    </a>
                </nav>
            </div>
        </div>
    </div>
</body>
</html>