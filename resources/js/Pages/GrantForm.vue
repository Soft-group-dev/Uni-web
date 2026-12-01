<template>
  <div class="main">
    <!-- Page Title -->
    <div class="page-title" style="color:#fff;">
      <div class="container d-lg-flex justify-content-between align-items-center py-4">
        <h1 class="mb-2 mb-lg-0">Universitet Iftixori</h1>
        <nav class="breadcrumbs">
          <ol class="m-0">
            <li>
              <inertia-link href="/" class="text-dark">Home</inertia-link>
            </li>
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
                  Grant ikki turda — <strong>50%</strong> va <strong>25%</strong> chegirma shaklida taqdim etiladi.
                </p>

                <p>
                  Tanlov natijalari quyidagi mezonlar asosida baholanadi va eng yuqori ball to‘plagan talabalar grant sovrindori bo‘ladi.
                </p>

                <form @submit.prevent="submitForm" enctype="multipart/form-data">
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label">Familiya, ism, sharif *</label>
                      <input v-model="form.fio" type="text" class="form-control border-danger" required />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Fakultet *</label>
                      <input v-model="form.faculty" type="text" class="form-control border-danger" required />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Yo‘nalish *</label>
                      <select v-model="form.direction" class="form-select border-danger" required>
                        <option value="">— Yo‘nalishni tanlang —</option>
                        <option v-for="major in majors" :key="major.id" :value="major.title">
                          {{ major.title }}
                        </option>
                      </select>
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">Kurs *</label>
                      <input v-model="form.course" type="number" class="form-control border-danger" required />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">Guruh</label>
                      <input v-model="form.group" type="text" class="form-control border-danger" />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Telefon *</label>
                      <input v-model="form.phone" type="text" class="form-control border-danger" required />
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Email *</label>
                      <input v-model="form.email" type="email" class="form-control border-danger" required />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">O‘rtacha baho (GPA)</label>
                      <input v-model.number="form.gpa" type="number" step="0.01" class="form-control border-danger" />
                    </div>

                    <div class="col-md-3">
                      <label class="form-label">Qoldirilgan soatlar</label>
                      <input v-model.number="form.absences" type="number" class="form-control border-danger" />
                    </div>

                    <!-- Til bilish bo'limi -->
                    <div class="col-md-6">
                      <label class="form-label">Til bilish darajasi</label>
                      <select v-model="form.lang" class="form-select border-danger">
                        <option value="">— Tanlang —</option>
                        <option value="C2">C1/C2 yoki IELTS 7+</option>
                        <option value="B2">B2 yoki IELTS 5.5+</option>
                        <option value="B1">B1</option>
                        <option value="mavjud_emas">Mavjud emas</option>
                      </select>
                      <small class="text-muted">Til sertifikatingiz mavjud bo‘lsa, quyida yuklang.</small>
                    </div>

                    <div class="col-md-6">
                      <label class="form-label">Til Sertifikati (IELTS/CEFR/...)</label>
                      <input @change="handleFile($event, 'lang_certificate')" type="file" accept=".pdf,.jpg,.png" class="form-control border-danger" />
                    </div>

                    <div class="col-12">
                      <label class="form-label">Ilmiy ishlar / loyihalar</label>
                      <textarea v-model="form.works" class="form-control border-danger" rows="3" placeholder="Har bir ishni yangi qatorga yozing: nomi — nashr/konferensiya — yil"></textarea>
                    </div>

                    <div class="col-12">
                      <label class="form-label">Hujjatlarni yuklash (PDF yoki ZIP)</label>
                      <input @change="handleFile($event, 'files')" type="file" multiple class="form-control border-danger" />
                    </div>
                  </div>

                  <div class="d-flex justify-content-between align-items-center mt-4">
                    <button type="button" @click="calcScore" class="btn btn-outline-danger">Taxminiy Ballni Hisoblash</button>

                    <div class="text-center my-4">
                      <button type="button" class="btn text-white px-4 py-2" style="background-color:#a50e0e;" @click="showModal">
                        <i class="bi bi-info-circle me-2"></i> “Universitet Iftixori” Nizomi
                      </button>
                    </div>

                    <button type="submit" class="btn text-white btn-lg" style="background-color:#a50e0e;">Arizani Yuborish</button>
                  </div>

                  <div v-if="scoreResult !== null" class="alert alert-info mt-3">
                    <strong>Taxminiy ball:</strong> {{ scoreResult }} / 100
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Modal -->
    <div class="modal fade" id="grantRulesModal" tabindex="-1" aria-hidden="true" ref="grantModal">
      <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
          <div class="modal-header text-white">
            <h5 class="modal-title">“Universitet Iftixori” Grant Nizomi</h5>
            <button type="button" class="btn-close btn-close-white" @click="hideModal"></button>
          </div>
          <div class="modal-body" style="white-space: pre-line; line-height:1.6;">
            <!-- Shu yerga oldingi text copy qilinadi yoki qisqartiriladi -->
            <p>Grant nizomi matni shu yerda...</p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn text-white" style="background-color:#a50e0e;" @click="hideModal">Yopish</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { Inertia } from '@inertiajs/inertia'
import { ref, reactive, onMounted } from 'vue'

export default {
  props: {
    majors: Array
  },
  setup(props) {
    const form = reactive({
      fio: '',
      faculty: '',
      direction: '',
      course: '',
      group: '',
      phone: '',
      email: '',
      gpa: 0,
      absences: 0,
      lang: '',
      lang_certificate: null,
      works: '',
      files: []
    })

    const scoreResult = ref(null)
    const grantModal = ref(null)

    const handleFile = (e, key) => {
      if (key === 'lang_certificate') form.lang_certificate = e.target.files[0]
      else form.files = Array.from(e.target.files)
    }

    const calcScore = () => {
      let gpaPoints = Math.min(20, (form.gpa / 100) * 20)
      let attPoints = 0
      if (form.absences === 0) attPoints = 10
      else if (form.absences <= 2) attPoints = 7
      else if (form.absences <= 4) attPoints = 5
      else if (form.absences <= 6) attPoints = 3
      else attPoints = 0

      let langPoints = 0
      if (form.lang === 'C2') langPoints = 30
      else if (form.lang === 'B2') langPoints = 20
      else if (form.lang === 'B1') langPoints = 10

      scoreResult.value = Math.round(gpaPoints + attPoints + langPoints)
    }

    const showModal = () => {
      const modal = new bootstrap.Modal(grantModal.value)
      modal.show()
    }
    const hideModal = () => {
      const modal = bootstrap.Modal.getInstance(grantModal.value)
      modal.hide()
    }

    const submitForm = () => {
      const data = new FormData()
      for (let key in form) {
        if (key === 'files') {
          form.files.forEach(file => data.append('files[]', file))
        } else data.append(key, form[key])
      }

      Inertia.post('/grant', data)
    }

    onMounted(() => {
      if (!localStorage.getItem('grantModalShown')) {
        showModal()
        localStorage.setItem('grantModalShown', 'true')
      }
    })

    return { form, scoreResult, handleFile, calcScore, showModal, hideModal, submitForm, grantModal }
  }
}
</script>

<style scoped>
.page-title {
  background-color: #a50e0e;
}
</style>