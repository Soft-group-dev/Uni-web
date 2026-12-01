@extends('front-end.master')

@section('content')
    <main class="main">

        <!-- Page Title -->
        <div class="page-title" style="color:#fff;">
            <div class="container d-lg-flex justify-content-between align-items-center py-4">
                <h1 class="mb-2 mb-lg-0">Universitet Iftixori</h1>
                <nav class="breadcrumbs">
                    <ol class="m-0">
                        <li><a href="{{ route('home') }}" class="text-dark">Home</a></li>
                        <li class="current text-dark">Grant Arizasi</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!-- End Page Title -->

        <section id="grant-apply" class="section py-5">
            <div class="container" data-aos="fade-up" data-aos-delay="100">
                <div class="row justify-content-center">

                    <div class="col-lg-10">
                        <div class="card border-0 shadow-sm">
                            <div class="card-header text-white">
                                <h4 class="mb-0 text-center">“Universitet Iftixori” Grant Arizasi</h4>
                            </div>
                            <div class="card-body p-4">

                                <p class="mb-4">
                                    KUAFda eng faol, bilimli va iqtidorli talabalarni rag‘batlantirish maqsadida
                                    “Universitet iftixori” nomli grant tanlovi o‘tkaziladi.
                                    Grant ikki turda — <strong>50%</strong> va <strong>25%</strong> chegirma shaklida taqdim
                                    etiladi.
                                </p>

                                <p>
                                    Tanlov natijalari quyidagi mezonlar asosida baholanadi va eng yuqori ball to‘plagan
                                    talabalar grant sovrindori bo‘ladi.
                                </p>

                                <form id="grantForm" action="{{ route('grant.store') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Familiya, ism, sharif *</label>
                                            <input type="text" name="fio" class="form-control border-danger"
                                                required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Fakultet *</label>
                                            <input type="text" name="faculty" class="form-control border-danger"
                                                required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Yo‘nalish *</label>
                                            <select name="direction" class="form-select border-danger" required>
                                                <option value="">— Yo‘nalishni tanlang —</option>
                                                @foreach ($majors as $major)
                                                    <option value="{{ $major->title }}">{{ $major->title }}</option>
                                                @endforeach
                                            </select>
                                        </div>


                                        <div class="col-md-3">
                                            <label class="form-label">Kurs *</label>
                                            <input type="number" name="course" class="form-control border-danger"
                                                required>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Guruh</label>
                                            <input type="text" name="group" class="form-control border-danger">
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Telefon *</label>
                                            <input type="text" name="phone" class="form-control border-danger"
                                                required>
                                        </div>

                                        <div class="col-md-6">
                                            <label class="form-label">Email *</label>
                                            <input type="email" name="email" class="form-control border-danger"
                                                required>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">O‘rtacha baho (GPA)</label>
                                            <input type="number" step="0.01" name="gpa" id="gpa"
                                                class="form-control border-danger">
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label">Qoldirilgan soatlar</label>
                                            <input type="number" name="absences" id="absences"
                                                class="form-control border-danger">
                                        </div>

                                        <!-- Til bilish bo'limi -->
                                        <div class="col-md-6">
                                            <label class="form-label">Til bilish darajasi</label>
                                            <select name="lang" id="lang" class="form-select border-danger">
                                                <option value="">— Tanlang —</option>
                                                <option value="C2">C1/C2 yoki IELTS 7+</option>
                                                <option value="B2">B2 yoki IELTS 5.5+</option>
                                                <option value="B1">B1</option>
                                                <option value="mavjud_emas">Mavjud emas</option>
                                            </select>
                                            <small class="text-muted">Til sertifikatingiz mavjud bo‘lsa, quyida
                                                yuklang.</small>
                                        </div>

                                        <!-- Til sertifikati fayli -->
                                        <div class="col-md-6">
                                            <label class="form-label">Til Sertifikati (IELTS/CEFR/...) *</label>
                                            <input type="file" name="lang_certificate" class="form-control border-danger"
                                                accept=".pdf,.jpg,.png">
                                        </div>

                                        <div class="col-12">
                                            <label class="form-label">Ilmiy ishlar / loyihalar</label>
                                            <textarea name="works" class="form-control border-danger" rows="3"
                                                placeholder="Har bir ishni yangi qatorga yozing: nomi — nashr/konferensiya — yil"></textarea>
                                        </div>



                                        <div class="col-12">
                                            <label class="form-label">Hujjatlarni yuklash (PDF yoki ZIP)</label>
                                            <input type="file" name="files[]" class="form-control border-danger"
                                                multiple>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mt-4">
                                        <button type="button" id="calcScore" class="btn btn-outline-danger">Taxminiy
                                            Ballni Hisoblash</button>
                                        <div class="text-center my-4">
                                            <button type="button" class="btn text-white px-4 py-2"
                                                style="background-color:#a50e0e;" data-bs-toggle="modal"
                                                data-bs-target="#grantRulesModal">
                                                <i class="bi bi-info-circle me-2"></i> “Universitet Iftixori” Nizomi
                                            </button>
                                        </div>
                                        <button type="submit" class="btn text-white btn-lg"
                                            style="background-color:#a50e0e;">Arizani Yuborish</button>
                                    </div>

                                    <div class="alert alert-info mt-3" id="scoreResult" style="display:none;"></div>
                                </form>
                            </div>
                        </div>

                        <div class="card mt-4 border-0 shadow-sm">
                            <div class="card-header text-white">
                                <h5 class="mb-0">Grant Mezonlari</h5>
                            </div>
                            <div class="card-body">
                                <ul class="mb-0">
                                    <li>Davomat – 0–10 ball</li>
                                    <li>Akademik ko‘rsatkich – 0–20 ball</li>
                                    <li>Ilmiy ishlar – 0–20 ball</li>
                                    <li>Tanlov va olimpiada – 0–10 ball</li>
                                    <li>Ijtimoiy faollik – 0–10 ball</li>
                                    <li>Tillar darajasi – 0–30 ball</li>
                                </ul>
                            </div>
                        </div>

                        <div class="card mt-4 border-0 shadow-sm">
                            <div class="card-header text-white">
                                <h5 class="mb-0">Qo‘shimcha Ma'lumot</h5>
                            </div>
                            <div class="card-body">
                                <p>Grantga arizalar <strong>1-noyabrdan 25-noyabrgacha</strong> qabul qilinadi.
                                    Tanlov yakunida komissiya natijalarni e’lon qiladi va eng yuqori ball to‘plagan
                                    talabalar grantga loyiq deb topiladi.</p>
                                <p>Arizaga ilova qilinadigan hujjatlar:</p>
                                <ol>
                                    <li>Ma'lumotnoma (ob’yektivka)</li>
                                    <li>Davomat ma'lumotlari</li>
                                    <li>Reyting qaydnomasidan ko‘chirma</li>
                                    <li>Ilmiy ishlar ro‘yxati va nusxalari</li>
                                    <li>Sertifikatlar, diplomlar, til guvohnomalari</li>
                                </ol>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    </main>
    <!-- UNIVERSITET IFTIXORI MODAL -->
    <div class="modal fade" id="grantRulesModal" tabindex="-1" aria-labelledby="grantRulesLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" s>
                    <h5 class="modal-title" id="grantRulesLabel">“Universitet Iftixori” Grant Nizomi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" style="white-space: pre-line; line-height:1.6;">
                    <h5>I. UMUMIY QOIDALAR</h5>
                    <p>
                        “Universitet iftixori” 50 va 25 foizli grant O‘zbekiston Respublikasi Prezidentining “Respublika
                        Oliy ta’lim muassasalarida tahsil olayotgan, ilmiy-tadqiqot faoliyati bilan shug‘ullanayotgan
                        iqtidorli yoshlarni yanada qo‘llab-quvvatlash to‘g‘risida”gi 2021-yil 9-sentabrdagi PF-6309-son,
                        O‘zbekiston Respublikasi Vazirlar Mahkamasining 2021-yil 4-noyabr №674-sonli hamda Prezidentning
                        2023-yil 10-avgust PF-132-sonli qarorlariga muvofiq amalga oshiriladi.
                    </p>

                    <p>1.2. Grant kunduzgi, sirtqi va masofaviy ta’lim shakllarida tahsil olayotgan, a’lo baholarga
                        o‘qiyotgan hamda ilmiy (ijodiy) ishlarda faol ishtirok etayotgan talabalar uchun mo‘ljallangan.</p>

                    <p>1.3. G‘oliblar Universitet Kengashi tomonidan tuzilgan maxsus komissiya tomonidan ishlab chiqilgan
                        mezonlar asosida tanlov yo‘li bilan aniqlanadi.</p>

                    <p>1.4. Grant tanlovi har semestr uchun alohida o‘tkaziladi va natijalar direktor tomonidan
                        tasdiqlanadi.</p>

                    <hr>
                    <h5>II. MAQSAD VA VAZIFALAR</h5>
                    <ul>
                        <li>Talabalarning bilim, malaka va ko‘nikmalarini takomillashtirish.</li>
                        <li>O‘qishga qiziqishni orttirish va yaratuvchanlik faoliyatini rivojlantirish.</li>
                        <li>Iqtidorli talabalarni rag‘batlantirish.</li>
                        <li>Talabalarni yetuk malakali kadr sifatida tayyorlash.</li>
                        <li>Nomdor stipendiyalar bosqichlariga tayyorlash.</li>
                    </ul>

                    <hr>
                    <h5>III. TANLOVNI O‘TKAZISH TARTIBI</h5>
                    <p>Talabalar quyidagi hujjatlarni sayt orqali topshiradi:</p>
                    <ol>
                        <li>Ma’lumotnoma </li>
                        <li>Davomat haqida ma’lumot </li>
                        <li>O‘rtacha baho (GPA)</li>
                        <li>Ilmiy ishlar ro‘yxati va nusxalari;</li>
                        <li>Tanlov va olimpiadalardagi sertifikat, diplom va faxriy yorliqlar</li>
                        <li>Klub va to‘garaklardagi ishtirokni tasdiqlovchi hujjatlar (sertifikat, hisobot va h.k.)</li>
                        <li>Til bilish darajasini ko‘rsatuvchi sertifikat yoki guvohnoma.</li>
                    </ol>

                    <p><strong>Izoh:</strong> Barcha hujjatlar papkaga joylanadi. Muqovada talabgorning F.I.Sh., fakulteti,
                        yo‘nalishi, kursi va guruhi ko‘rsatiladi.</p>

                    <hr>
                    <h5>IV. YAKUNIY QOIDALAR</h5>
                    <ul>
                        <li>Baholash mezonlari 1-ilovada, ishchi guruh tarkibi 2-ilovada keltirilgan.</li>
                        <li>G‘oliblar soni universitet kengashi qarori bilan belgilanadi.</li>
                        <li>Tushunmovchiliklar qonun hujjatlari asosida hal qilinadi.</li>
                        <li>Nizom tasdiqlangan kundan boshlab kuchga kiradi.</li>
                        <li>Grant uchun arizani faqat 1 marta topshirish mumkin.</li>
                    </ul>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn text-white" style="background-color:#a50e0e;"
                        data-bs-dismiss="modal">Yopish</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modalni sahifa yuklanganda avtomatik ochish -->
    <script></script>

    <script>
        document.getElementById('calcScore').addEventListener('click', function() {
            const gpa = parseFloat(document.getElementById('gpa').value) || 0;
            const abs = parseInt(document.getElementById('absences').value) || 0;
            const lang = document.getElementById('lang').value;

            // GPA balli (0-20)
            let gpaPoints = Math.min(20, (gpa / 100) * 20);

            // Davomat balli (0-10)
            let attPoints = 0;
            if (abs === 0) attPoints = 10;
            else if (abs <= 2) attPoints = 7;
            else if (abs <= 4) attPoints = 5;
            else if (abs <= 6) attPoints = 3;
            else attPoints = 0;

            // Til balli (0-30)
            let langPoints = 0;
            if (lang === 'C2') langPoints = 30;
            else if (lang === 'B2') langPoints = 20;
            else if (lang === 'B1') langPoints = 10;

            const total = Math.round(gpaPoints + attPoints + langPoints);
            const result = document.getElementById('scoreResult');
            result.style.display = 'block';
            result.innerHTML = `<strong>Taxminiy ball:</strong> ${total} / 100 <br>
                (GPA: ${gpaPoints.toFixed(1)} | Davomat: ${attPoints} | Til: ${langPoints})`;
        });
        document.addEventListener('DOMContentLoaded', function() {

            if (!localStorage.getItem('grantModalShown')) {
                const grantModal = new bootstrap.Modal(document.getElementById('grantRulesModal'));
                grantModal.show();

                // Modal ko‘rsatilganini belgilaymiz (faqat 1 marta)
                localStorage.setItem('grantModalShown', 'true');
            }
        });
    </script>


@endsection
