<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Virtual ICU Visits - Bringing Families Closer During Critical Care</title>
    <meta name="description" content="Secure healthcare platform for virtual ICU visits. Connect families with ICU patients through doctor-approved video calls.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white">
    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-white/80 backdrop-blur-md z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="/" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center">
                    <i class="fas fa-heartbeat text-white"></i>
                </div>
                <span class="text-xl font-bold text-gray-800">Virtual ICU</span>
            </a>
            <div class="hidden md:flex items-center gap-8">
                <a href="#features" class="text-sm text-gray-600 hover:text-blue-600 transition-colors font-medium">Features</a>
                <a href="#how-it-works" class="text-sm text-gray-600 hover:text-blue-600 transition-colors font-medium">How It Works</a>
                <a href="#stats" class="text-sm text-gray-600 hover:text-blue-600 transition-colors font-medium">Impact</a>
                <a href="#faq" class="text-sm text-gray-600 hover:text-blue-600 transition-colors font-medium">FAQ</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary text-sm !py-2.5 !px-5">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-gray-600 hover:text-blue-600 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm !py-2.5 !px-5">Get Started</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-50 via-white to-cyan-50"></div>
        <div class="absolute top-20 right-0 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-30"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-cyan-100 rounded-full blur-3xl opacity-30"></div>
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 rounded-full text-blue-600 text-sm font-medium mb-6">
                        <i class="fas fa-shield-alt"></i> HIPAA Compliant & Secure
                    </div>
                    <h1 class="text-5xl lg:text-6xl font-extrabold text-gray-900 leading-tight mb-6">
                        Bringing Families <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-cyan-500">Closer</span> During Critical Care
                    </h1>
                    <p class="text-lg text-gray-500 leading-relaxed mb-8 max-w-lg">
                        Connect with your loved ones in the ICU through secure, doctor-approved virtual visits. Because presence matters, even from a distance.
                    </p>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" class="btn-primary text-base !py-4 !px-8">
                            <i class="fas fa-video mr-2"></i> Request a Visit
                        </a>
                        <a href="#how-it-works" class="btn-secondary text-base !py-4 !px-8">
                            Learn More <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                    <div class="flex items-center gap-6 mt-10">
                        <div class="flex -space-x-3">
                            <div class="w-10 h-10 rounded-full bg-blue-200 border-2 border-white flex items-center justify-center text-xs font-bold text-blue-700">JK</div>
                            <div class="w-10 h-10 rounded-full bg-emerald-200 border-2 border-white flex items-center justify-center text-xs font-bold text-emerald-700">SL</div>
                            <div class="w-10 h-10 rounded-full bg-purple-200 border-2 border-white flex items-center justify-center text-xs font-bold text-purple-700">MR</div>
                            <div class="w-10 h-10 rounded-full bg-amber-200 border-2 border-white flex items-center justify-center text-xs font-bold text-amber-700">+5</div>
                        </div>
                        <div><p class="text-sm font-semibold text-gray-700">2,000+ families</p><p class="text-xs text-gray-400">connected this month</p></div>
                    </div>
                </div>
                <div class="relative hidden lg:block">
                    <div class="relative bg-gradient-to-br from-blue-100 to-cyan-50 rounded-3xl p-8 shadow-soft">
                        <div class="bg-white rounded-2xl shadow-card p-6 mb-4">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-12 h-12 bg-emerald-100 rounded-full flex items-center justify-center"><i class="fas fa-video text-emerald-600"></i></div>
                                <div><p class="font-semibold text-gray-800">Virtual Visit Active</p><p class="text-xs text-gray-400">ICU Room 204 • Dr. Sarah Johnson</p></div>
                                <span class="ml-auto flex items-center gap-1 text-emerald-500 text-xs font-medium"><span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span> Live</span>
                            </div>
                            <div class="bg-gray-100 rounded-xl h-40 flex items-center justify-center"><i class="fas fa-user-friends text-4xl text-gray-300"></i></div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-white rounded-xl p-4 shadow-sm"><p class="text-2xl font-bold text-blue-600">256</p><p class="text-xs text-gray-400">Active Visits Today</p></div>
                            <div class="bg-white rounded-xl p-4 shadow-sm"><p class="text-2xl font-bold text-emerald-600">99.8%</p><p class="text-xs text-gray-400">Uptime</p></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4">Built for Healthcare Excellence</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Every feature designed with patient safety, family comfort, and medical compliance in mind.</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                $features = [
                    ['icon' => 'fa-lock', 'color' => 'blue', 'title' => 'Secure Video Calls', 'desc' => 'End-to-end encrypted video sessions ensure complete privacy for patients and families.'],
                    ['icon' => 'fa-user-md', 'color' => 'emerald', 'title' => 'Doctor Approved Visits', 'desc' => 'Every visit is reviewed and approved by the attending physician for patient safety.'],
                    ['icon' => 'fa-calendar-check', 'color' => 'purple', 'title' => 'Real-Time Scheduling', 'desc' => 'Schedule visits at convenient times with real-time availability and instant confirmations.'],
                    ['icon' => 'fa-shield-alt', 'color' => 'cyan', 'title' => 'Privacy & Encryption', 'desc' => 'HIPAA-compliant platform with enterprise-grade security and data protection.'],
                    ['icon' => 'fa-heartbeat', 'color' => 'rose', 'title' => 'ICU Patient Monitoring', 'desc' => 'Doctors can monitor patient status and manage visit access from a unified dashboard.'],
                    ['icon' => 'fa-comments', 'color' => 'amber', 'title' => 'Family Communication', 'desc' => 'Keep families informed with visit updates, approvals, and meeting notifications.'],
                ];
                @endphp
                @foreach($features as $f)
                <div class="card group hover:border-{{ $f['color'] }}-200">
                    <div class="w-14 h-14 bg-{{ $f['color'] }}-100 rounded-2xl flex items-center justify-center mb-5 group-hover:scale-110 transition-transform duration-300">
                        <i class="fas {{ $f['icon'] }} text-{{ $f['color'] }}-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $f['title'] }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-extrabold text-gray-900 mb-4">How It Works</h2>
                <p class="text-gray-500 max-w-2xl mx-auto">Four simple steps to connect with your loved one in the ICU.</p>
            </div>
            <div class="grid md:grid-cols-4 gap-8">
                @php
                $steps = [
                    ['num' => '01', 'icon' => 'fa-user-plus', 'title' => 'Register', 'desc' => 'Create your family member account with secure credentials.'],
                    ['num' => '02', 'icon' => 'fa-calendar-alt', 'title' => 'Request Visit', 'desc' => 'Select your patient and choose a preferred visit time.'],
                    ['num' => '03', 'icon' => 'fa-check-circle', 'title' => 'Doctor Approval', 'desc' => 'The attending doctor reviews and approves your visit.'],
                    ['num' => '04', 'icon' => 'fa-video', 'title' => 'Join Video Call', 'desc' => 'Connect securely via video to see your loved one.'],
                ];
                @endphp
                @foreach($steps as $i => $step)
                <div class="relative text-center group">
                    @if($i < 3)<div class="hidden md:block absolute top-10 left-1/2 w-full h-0.5 bg-gradient-to-r from-blue-200 to-blue-100"></div>@endif
                    <div class="relative z-10 w-20 h-20 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg group-hover:scale-110 transition-transform duration-300">
                        <i class="fas {{ $step['icon'] }} text-white text-2xl"></i>
                    </div>
                    <span class="text-xs font-bold text-blue-400 tracking-wider">STEP {{ $step['num'] }}</span>
                    <h3 class="text-lg font-bold text-gray-800 mt-2 mb-2">{{ $step['title'] }}</h3>
                    <p class="text-sm text-gray-500">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="py-24 bg-gradient-to-br from-blue-600 to-cyan-600 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10"><div class="absolute top-10 left-10 w-40 h-40 border border-white rounded-full"></div><div class="absolute bottom-10 right-10 w-60 h-60 border border-white rounded-full"></div></div>
        <div class="relative max-w-7xl mx-auto px-6">
            <div class="text-center mb-16"><h2 class="text-4xl font-extrabold text-white mb-4">Our Impact</h2><p class="text-blue-100 max-w-lg mx-auto">Making a difference in healthcare, one virtual visit at a time.</p></div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                @php $counters = [['val'=>'5,200+','label'=>'Patients Connected'],['val'=>'12,800+','label'=>'Successful Visits'],['val'=>'150+','label'=>'Hospitals Supported'],['val'=>'480+','label'=>'Doctors Active']]; @endphp
                @foreach($counters as $c)
                <div class="text-center"><p class="text-4xl md:text-5xl font-extrabold text-white mb-2 animate-count">{{ $c['val'] }}</p><p class="text-blue-200 text-sm font-medium">{{ $c['label'] }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-16"><h2 class="text-4xl font-extrabold text-gray-900 mb-4">What Families Say</h2><p class="text-gray-500 max-w-2xl mx-auto">Real stories from real families who stayed connected.</p></div>
            <div class="grid md:grid-cols-3 gap-8">
                @php $testimonials = [
                    ['name'=>'Jennifer K.','role'=>'Daughter','text'=>'Being able to see my father in the ICU from 500 miles away gave me peace of mind. The video quality was excellent and the process was seamless.','stars'=>5],
                    ['name'=>'Dr. Rajesh P.','role'=>'ICU Physician','text'=>'This platform has transformed how we handle family visits. It reduces physical traffic in the ICU while keeping families connected and informed.','stars'=>5],
                    ['name'=>'Marcus & Linda W.','role'=>'Family Members','text'=>'When our son was in the ICU, virtual visits were our lifeline. The scheduling was easy and the doctors were so supportive through the process.','stars'=>5],
                ]; @endphp
                @foreach($testimonials as $t)
                <div class="card">
                    <div class="flex gap-1 mb-4">@for($i=0;$i<$t['stars'];$i++)<i class="fas fa-star text-amber-400 text-sm"></i>@endfor</div>
                    <p class="text-gray-600 text-sm leading-relaxed mb-6">"{{ $t['text'] }}"</p>
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-sm font-bold text-blue-600">{{ substr($t['name'],0,1) }}</div>
                        <div><p class="font-semibold text-gray-800 text-sm">{{ $t['name'] }}</p><p class="text-xs text-gray-400">{{ $t['role'] }}</p></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="py-24 bg-white">
        <div class="max-w-3xl mx-auto px-6">
            <div class="text-center mb-16"><h2 class="text-4xl font-extrabold text-gray-900 mb-4">Frequently Asked Questions</h2></div>
            @php $faqs = [
                ['q'=>'How do I schedule a virtual ICU visit?','a'=>'Register as a family member, link to your patient, select a preferred time, and submit a visit request. The attending doctor will review and approve it.'],
                ['q'=>'Is the video call secure?','a'=>'Yes. All video calls are encrypted and hosted on secure Jitsi Meet servers. Only authorized users can join approved meeting rooms.'],
                ['q'=>'Can I visit anytime I want?','a'=>'Visits must be scheduled and approved by the attending doctor to ensure patient safety and avoid interference with medical procedures.'],
                ['q'=>'What devices can I use?','a'=>'You can join from any device with a browser and camera — desktop, laptop, tablet, or smartphone. No app installation required.'],
                ['q'=>'How long can a virtual visit last?','a'=>'Typical visits are 15-30 minutes, but duration is determined by the attending physician based on patient condition.'],
            ]; @endphp
            <div class="space-y-4">
                @foreach($faqs as $i => $faq)
                <div class="card cursor-pointer" onclick="toggleFaq({{ $i }})">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-800">{{ $faq['q'] }}</h3>
                        <i id="faq-icon-{{ $i }}" class="fas fa-chevron-down text-gray-400 transition-transform duration-300"></i>
                    </div>
                    <div id="faq-answer-{{ $i }}" class="hidden mt-4 text-sm text-gray-500 leading-relaxed">{{ $faq['a'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-12 mb-12">
                <div>
                    <div class="flex items-center gap-3 mb-4"><div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center"><i class="fas fa-heartbeat text-white"></i></div><span class="text-xl font-bold text-white">Virtual ICU</span></div>
                    <p class="text-sm leading-relaxed">Connecting families with ICU patients through secure, doctor-approved virtual visits.</p>
                </div>
                <div><h4 class="font-semibold text-white mb-4">Platform</h4><ul class="space-y-2 text-sm"><li><a href="#features" class="hover:text-white transition-colors">Features</a></li><li><a href="#how-it-works" class="hover:text-white transition-colors">How It Works</a></li><li><a href="#" class="hover:text-white transition-colors">Pricing</a></li></ul></div>
                <div><h4 class="font-semibold text-white mb-4">Support</h4><ul class="space-y-2 text-sm"><li><a href="#faq" class="hover:text-white transition-colors">FAQ</a></li><li><a href="#" class="hover:text-white transition-colors">Contact Us</a></li><li><a href="#" class="hover:text-white transition-colors">Privacy Policy</a></li></ul></div>
                <div><h4 class="font-semibold text-white mb-4">Connect</h4><div class="flex gap-3"><a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors"><i class="fab fa-twitter"></i></a><a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors"><i class="fab fa-linkedin"></i></a><a href="#" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-blue-600 transition-colors"><i class="fab fa-github"></i></a></div></div>
            </div>
            <div class="pt-8 border-t border-gray-800 text-center text-sm">&copy; {{ date('Y') }} Virtual ICU Visits. All rights reserved.</div>
        </div>
    </footer>

    <script>
    function toggleFaq(i) {
        const answer = document.getElementById('faq-answer-' + i);
        const icon = document.getElementById('faq-icon-' + i);
        answer.classList.toggle('hidden');
        icon.classList.toggle('rotate-180');
    }
    </script>
</body>
</html>
