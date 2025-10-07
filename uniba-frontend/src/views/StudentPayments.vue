<script setup>
import { ref, onMounted, watch, nextTick } from 'vue'
import axios from 'axios'
import {
  Table, TableHeader, TableBody, TableRow, TableHead, TableCell
} from '@/components/ui/table'
import {
  Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter
} from '@/components/ui/dialog'
import { Button } from '@/components/ui/button'
import {
  DropdownMenu, DropdownMenuTrigger, DropdownMenuContent, DropdownMenuItem
} from '@/components/ui/dropdown-menu'
import { ChevronLeft, ChevronRight, Plus, MoreHorizontal } from 'lucide-vue-next'
import { useToast } from '@/components/ui/toast'
import { Input } from '@/components/ui/input'

const { toast } = useToast()

const items = ref([])
const loading = ref(false)
const error = ref(null)
const meta = ref({
  current_page: 1,
  last_page: 1,
  total: 0,
})
const currentPage = ref(1)
const perPage = ref(50)
const searchQuery = ref('')

const showModal = ref(false)
const showDeleteModal = ref(false)
const saving = ref(false)
const editingItem = ref(null)
const deletingItem = ref(null)

// Dropdown data
const paymentGroups = ref([])
const jurusanList = ref([])
const semesterCodes = ref([])
const phases = ref([])
const paymentTypes = ref([])
const studentStatuses = ref([])
const loadingFormData = ref(false)
const loadingSemester = ref(false)
const loadingPhases = ref(false)

const form = ref({
  id: '',
  payment_group_id: '',
  jurusan: '',
  semester_code: '',
  payment_phase_id: '',
  payment_type_id: '',
  custcode_metadata: '',
  nama: '',
  amount: '',
  generated: 0,
  student_status_id: '',
})

const resetForm = () => {
  form.value = {
    id: '',
    payment_group_id: '',
    jurusan: '',
    semester_code: '',
    payment_phase_id: '',
    payment_type_id: '',
    custcode_metadata: '',
    nama: '',
    amount: '',
    generated: 0,
    student_status_id: '',
  }
  semesterCodes.value = []
  phases.value = []
  editingItem.value = null
}

// Fetch dropdown data
const fetchFormData = async () => {
  loadingFormData.value = true
  try {
    const response = await axios.get('http://localhost:8000/api/student-payments/form-data')
    paymentGroups.value = response.data.payment_groups || []
    jurusanList.value = response.data.jurusan || []
    paymentTypes.value = response.data.payment_types || []
    studentStatuses.value = response.data.student_statuses || []
  } catch (err) {
    console.error('Failed to fetch form data:', err)
    toast({
      title: 'Error',
      description: 'Gagal mengambil data dropdown.',
      variant: 'destructive',
    })
  } finally {
    loadingFormData.value = false
  }
}

// Fetch semester codes based on payment group and jurusan
const fetchSemesterCodes = async () => {
  if (!form.value.payment_group_id || !form.value.jurusan) {
    semesterCodes.value = []
    phases.value = []
    form.value.semester_code = ''
    form.value.payment_phase_id = ''
    return
  }

  loadingSemester.value = true
  try {
    const response = await axios.get('http://localhost:8000/api/student-payments/semester-codes', {
      params: {
        payment_group_id: form.value.payment_group_id,
        jurusan: form.value.jurusan,
      }
    })
    semesterCodes.value = response.data.semester_codes || []
    phases.value = []
    form.value.semester_code = ''
    form.value.payment_phase_id = ''
  } catch (err) {
    console.error('Failed to fetch semester codes:', err)
    toast({
      title: 'Error',
      description: 'Gagal mengambil data semester.',
      variant: 'destructive',
    })
  } finally {
    loadingSemester.value = false
  }
}

// Fetch phases based on payment group, jurusan, and semester
const fetchPhases = async () => {
  if (!form.value.payment_group_id || !form.value.jurusan || !form.value.semester_code) {
    phases.value = []
    form.value.payment_phase_id = ''
    return
  }

  loadingPhases.value = true
  try {
    const response = await axios.get('http://localhost:8000/api/student-payments/phases', {
      params: {
        payment_group_id: form.value.payment_group_id,
        jurusan: form.value.jurusan,
        semester_code: form.value.semester_code,
      }
    })
    phases.value = response.data.phases || []
    form.value.payment_phase_id = ''
  } catch (err) {
    console.error('Failed to fetch phases:', err)
    toast({
      title: 'Error',
      description: 'Gagal mengambil data phase.',
      variant: 'destructive',
    })
  } finally {
    loadingPhases.value = false
  }
}

// Watch for changes in payment group or jurusan
watch(() => [form.value.payment_group_id, form.value.jurusan], () => {
  fetchSemesterCodes()
}, { deep: true })

// Watch for changes in semester code
watch(() => form.value.semester_code, (newVal) => {
  // Fetch phases setiap kali semester berubah dan memiliki nilai
  if (newVal) {
    fetchPhases()
  }
})

const openAddModal = async () => {
  resetForm()
  if (paymentGroups.value.length === 0) {
    await fetchFormData()
  }
  showModal.value = true
}

const openEditModal = async (item) => {
  editingItem.value = item
  
  if (paymentGroups.value.length === 0) {
    await fetchFormData()
  }

  // Simpan data yang akan di-set setelah fetch
  const savedSemesterCode = item.payment_phase?.semester_code ? String(item.payment_phase.semester_code) : ''
  const savedPhaseId = item.payment_phase_id

  // Set initial values (tanpa semester_code dan payment_phase_id dulu)
  form.value = {
    id: item.id,
    payment_group_id: item.payment_phase?.study_program_payment?.payment_group_id || '',
    jurusan: item.payment_phase?.study_program_payment?.komponen_biaya?.id_jurusan || '',
    semester_code: '',
    payment_phase_id: '',
    payment_type_id: item.payment_type_id,
    custcode_metadata: item.custcode_metadata,
    nama: item.nama,
    amount: item.amount,
    generated: item.generated ? 1 : 0,
    student_status_id: item.student_status_id,
  }

  showModal.value = true

  // Fetch cascading data for edit mode setelah modal dibuka
  await nextTick()
  
  if (form.value.payment_group_id && form.value.jurusan) {
    await fetchSemesterCodes()
    await nextTick()
    
    form.value.semester_code = savedSemesterCode
    
    if (savedSemesterCode) {
      // Tunggu semester ter-set
      await nextTick()
      // Phase akan di-fetch otomatis oleh watch
      await new Promise(resolve => setTimeout(resolve, 300))
      
      // Set payment_phase_id dengan tipe data yang konsisten
      if (phases.value.length > 0) {
        const firstPhaseIdType = typeof phases.value[0].id
        if (firstPhaseIdType === 'number') {
          form.value.payment_phase_id = Number(savedPhaseId)
        } else {
          form.value.payment_phase_id = String(savedPhaseId)
        }
        
        // Force update dengan nextTick lagi
        await nextTick()
      }
    }
  }
}

const openDeleteModal = (item) => {
  deletingItem.value = item
  showDeleteModal.value = true
}

const closeModal = () => {
  showModal.value = false
  resetForm()
}

const closeDeleteModal = () => {
  showDeleteModal.value = false
  deletingItem.value = null
}

const saveItem = async () => {
  // Validation
  if (!form.value.payment_phase_id) {
    toast({
      title: 'Error',
      description: 'Silakan pilih payment phase terlebih dahulu.',
      variant: 'destructive',
    })
    return
  }

  saving.value = true
  try {
    const payload = {
      payment_phase_id: form.value.payment_phase_id,
      payment_type_id: form.value.payment_type_id,
      custcode_metadata: form.value.custcode_metadata,
      nama: form.value.nama,
      amount: form.value.amount,
      generated: form.value.generated,
      student_status_id: form.value.student_status_id,
    }

    if (editingItem.value) {
      await axios.put(`http://localhost:8000/api/student-payments/${form.value.id}`, payload)
      toast({ title: 'Success', description: 'Data berhasil diperbarui.' })
    } else {
      await axios.post('http://localhost:8000/api/student-payments', payload)
      toast({ title: 'Success', description: 'Data berhasil ditambahkan.' })
    }
    closeModal()
    fetchData(currentPage.value)
  } catch (err) {
    console.error(err.response?.data || err)
    toast({
      title: 'Error',
      description: err.response?.data?.message || 'Gagal menyimpan data.',
      variant: 'destructive',
    })
  } finally {
    saving.value = false
  }
}

const deleteItem = async () => {
  try {
    await axios.delete(`http://localhost:8000/api/student-payments/${deletingItem.value.id}`)
    toast({ title: 'Success', description: 'Data berhasil dihapus.' })
    closeDeleteModal()
    fetchData(currentPage.value)
  } catch (err) {
    toast({
      title: 'Error',
      description: 'Gagal menghapus data.',
      variant: 'destructive',
    })
  }
}

const fetchData = async (page = 1) => {
  loading.value = true
  error.value = null
  currentPage.value = page
  try {
    const response = await axios.get('http://localhost:8000/api/student-payments', {
      params: {
        page,
        per_page: perPage.value,
        search: searchQuery.value,
      },
    })

    items.value = response.data.data || []
    meta.value = {
      current_page: response.data.current_page,
      last_page: response.data.last_page,
      total: response.data.total,
    }
  } catch (err) {
    error.value = 'Gagal mengambil data.'
    console.error(err)
    toast({
      title: 'Error',
      description: error.value,
      variant: 'destructive',
    })
  } finally {
    loading.value = false
  }
}

onMounted(() => fetchData())

let searchTimeout = null
watch(searchQuery, () => {
  if (searchTimeout) clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => fetchData(1), 500)
})

// Computed properties untuk kondisi disabled dan text
const isSemesterDisabled = () => {
  return !form.value.payment_group_id || 
         !form.value.jurusan || 
         loadingSemester.value || 
         (semesterCodes.value.length === 0 && form.value.payment_group_id && form.value.jurusan && !loadingSemester.value)
}

const getSemesterPlaceholder = () => {
  if (loadingSemester.value) return 'Loading...'
  if (semesterCodes.value.length === 0 && form.value.payment_group_id && form.value.jurusan) {
    return 'Tidak ada Semester'
  }
  return 'Pilih Semester'
}

const isPhaseDisabled = () => {
  return !form.value.semester_code || 
         loadingPhases.value || 
         (phases.value.length === 0 && form.value.semester_code && !loadingPhases.value)
}

const getPhasePlaceholder = () => {
  if (loadingPhases.value) return 'Loading...'
  if (phases.value.length === 0 && form.value.semester_code) {
    return 'Tidak ada Phase'
  }
  return 'Pilih Payment Phase'
}
</script>

<template>
  <div class="flex flex-col justify-center my-2 w-full">
    <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-xl p-6 w-full">
      <h2 class="text-xl font-bold mb-4 py-6 px-1">Daftar Tagihan Manual</h2>

      <div class="flex items-center justify-between mb-4">
        <Input v-model="searchQuery" type="text" placeholder="Cari nama..." class="w-64" />
        <Button @click="openAddModal" class="flex items-center gap-2">
          <Plus class="w-4 h-4" /> Tambah Data
        </Button>
      </div>

      <div v-if="loading" class="text-center py-6">Loading...</div>
      <div v-else-if="error" class="text-center py-6 text-red-500">{{ error }}</div>
      <div v-else>
        <Table>
          <TableHeader>
            <TableRow>
              <TableHead>ID</TableHead>
              <TableHead>Payment Phase</TableHead>
              <TableHead>Payment Date</TableHead>
              <TableHead>Payment Semester</TableHead>
              <TableHead>Payment Group</TableHead>
              <TableHead>Program Studi</TableHead>
              <TableHead>Payment Type</TableHead>
              <TableHead>Custcode Metadata</TableHead>
              <TableHead>Nama</TableHead>
              <TableHead>Amount</TableHead>
              <TableHead>Generated</TableHead>
              <TableHead>Student Status</TableHead>
              <TableHead>Aksi</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            <TableRow v-for="item in items" :key="item.id">
              <TableCell>{{ item.id }}</TableCell>
              <TableCell>Phase {{ item.payment_phase?.phase || '-' }}</TableCell>
              <TableCell>
                {{ item.payment_phase?.start_datetime_payment
                  ? new Date(item.payment_phase.start_datetime_payment).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' })
                  : '-' }} - {{ item.payment_phase?.end_datetime_payment
                  ? new Date(item.payment_phase.end_datetime_payment).toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' })
                  : '-' }}
              </TableCell>
              <TableCell>{{ item.payment_phase?.semester_code || '-' }}</TableCell>
              <TableCell>{{ item.payment_phase?.study_program_payment?.payment_group?.name || '-' }}</TableCell>
              <TableCell>
                {{ 
                  item.payment_phase?.study_program_payment?.komponen_biaya?.id_jurusan || '-'
                }} -
                {{
                  item.payment_phase?.study_program_payment?.komponen_biaya?.program_studi?.programstudi
                    || item.payment_phase?.study_program_payment?.komponen_biaya?.id_jurusan
                    || '-'
                }}
              </TableCell>
              <TableCell>{{ item.payment_type?.name || '-' }}</TableCell>
              <TableCell>{{ item.custcode_metadata }}</TableCell>
              <TableCell>{{ item.nama }}</TableCell>
              <TableCell>Rp {{ Number(item.amount).toLocaleString('id-ID') }}</TableCell>
              <TableCell>{{ item.generated ? 'Yes' : 'No' }}</TableCell>
              <TableCell>{{ item.student_status?.name || '-' }}</TableCell>
              <TableCell>
                <DropdownMenu>
                  <DropdownMenuTrigger as-child>
                    <button class="p-2 rounded hover:bg-gray-200">
                      <MoreHorizontal class="w-4 h-4" />
                    </button>
                  </DropdownMenuTrigger>
                  <DropdownMenuContent align="end">
                    <DropdownMenuItem @click="openEditModal(item)">Edit</DropdownMenuItem>
                    <DropdownMenuItem
                      @click="openDeleteModal(item)"
                      class="text-red-600"
                    >
                      Delete
                    </DropdownMenuItem>
                  </DropdownMenuContent>
                </DropdownMenu>
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>

      <!-- Pagination -->
      <div class="flex justify-between items-center mt-4 p-6">
        <Button
          :disabled="meta.current_page <= 1 || loading"
          @click="fetchData(currentPage - 1)"
          variant="outline"
          size="sm"
        >
          <ChevronLeft class="w-4 h-4" /> Prev
        </Button>
        <span>
          Page {{ meta.current_page }} of {{ meta.last_page }}
          (Total: {{ meta.total }} data)
        </span>
        <Button
          :disabled="meta.current_page >= meta.last_page || loading"
          @click="fetchData(currentPage + 1)"
          variant="outline"
          size="sm"
        >
          Next <ChevronRight class="w-4 h-4" />
        </Button>
      </div>
    </div>

    <!-- Modal Add/Edit -->
    <Dialog :open="showModal" @update:open="closeModal">
      <DialogContent class="max-w-2xl max-h-[90vh] overflow-y-auto">
        <DialogHeader>
          <DialogTitle>{{ editingItem ? 'Edit Data' : 'Tambah Data' }}</DialogTitle>
        </DialogHeader>
        <div v-if="loadingFormData" class="text-center py-4">Loading form data...</div>
        <div v-else class="grid gap-4 py-4">
          
          <!-- Payment Group -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Payment Group</label>
            <select 
              v-model.number="form.payment_group_id" 
              class="col-span-3 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="" disabled>Pilih Payment Group</option>
              <option 
                v-for="group in paymentGroups" 
                :key="group.id" 
                :value="group.id"
              >
                {{ group.name }}
              </option>
            </select>
          </div>

          <!-- Jurusan -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Jurusan</label>
            <select 
              v-model="form.jurusan" 
              class="col-span-3 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
              :disabled="!form.payment_group_id"
            >
              <option value="" disabled>Pilih Jurusan</option>
              <option 
                v-for="jurusan in jurusanList" 
                :key="jurusan.id_jurusan" 
                :value="jurusan.id_jurusan"
              >
                {{ jurusan.id_jurusan }} - {{ jurusan.nama_programstudi }}
              </option>
            </select>
          </div>

          <!-- Semester Code -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Semester</label>
            <select 
              v-model="form.semester_code" 
              class="col-span-3 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
              :disabled="isSemesterDisabled()"
              @change="fetchPhases"
            >
              <option value="" disabled>
                {{ getSemesterPlaceholder() }}
              </option>
              <option 
                v-for="semester in semesterCodes" 
                :key="semester" 
                :value="semester"
              >
                {{ semester }}
              </option>
            </select>
          </div>

          <!-- Payment Phase -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Payment Phase</label>
            <select 
              v-model.number="form.payment_phase_id" 
              class="col-span-3 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
              :disabled="isPhaseDisabled()"
            >
              <option value="" disabled>
                {{ getPhasePlaceholder() }}
              </option>
              <option 
                v-for="phase in phases" 
                :key="phase.id" 
                :value="phase.id"
              >
                Phase {{ phase.phase }} ({{ phase.start_datetime_payment ? new Date(phase.start_datetime_payment).toLocaleDateString('id-ID') : '-' }} - {{ phase.end_datetime_payment ? new Date(phase.end_datetime_payment).toLocaleDateString('id-ID') : '-' }})
              </option>
            </select>
          </div>

          <!-- Payment Type -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Payment Type</label>
            <select 
              v-model.number="form.payment_type_id" 
              class="col-span-3 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="" disabled>Pilih Payment Type</option>
              <option 
                v-for="type in paymentTypes" 
                :key="type.id" 
                :value="type.id"
              >
                {{ type.name }}
              </option>
            </select>
          </div>

          <!-- Custcode Metadata -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Custcode Metadata</label>
            <Input
              v-model="form.custcode_metadata"
              class="col-span-3"
              type="text"
              maxlength="13"
              pattern="\d*"
              @input="form.custcode_metadata = form.custcode_metadata.replace(/\D/g, '').slice(0, 13)"
            />
          </div>

          <!-- Nama -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Nama</label>
            <Input v-model="form.nama" class="col-span-3" />
          </div>

          <!-- Amount -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Amount</label>
            <Input v-model="form.amount" class="col-span-3" type="number" />
          </div>

          <!-- Generated -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Generated</label>
            <select 
              v-model.number="form.generated" 
              class="col-span-3 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option :value="1">Yes</option>
              <option :value="0">No</option>
            </select>
          </div>

          <!-- Student Status -->
          <div class="grid grid-cols-4 items-center gap-4">
            <label class="text-right font-medium">Student Status</label>
            <select 
              v-model.number="form.student_status_id" 
              class="col-span-3 border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              <option value="" disabled>Pilih Student Status</option>
              <option 
                v-for="status in studentStatuses" 
                :key="status.id" 
                :value="status.id"
              >
                {{ status.name }}
              </option>
            </select>
          </div>

        </div>
        <DialogFooter>
          <Button variant="outline" @click="closeModal" :disabled="saving">Batal</Button>
          <Button @click="saveItem" :disabled="saving || loadingFormData">
            {{ saving ? 'Menyimpan...' : 'Simpan' }}
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>

    <!-- Modal Delete -->
    <Dialog :open="showDeleteModal" @update:open="closeDeleteModal">
      <DialogContent>
        <DialogHeader><DialogTitle>Konfirmasi Hapus</DialogTitle></DialogHeader>
        <div class="py-4">
          <p>Apakah Anda yakin ingin menghapus data ini?</p>
          <p v-if="deletingItem" class="mt-2 font-semibold">{{ deletingItem.nama }}</p>
        </div>
        <DialogFooter>
          <Button variant="outline" @click="closeDeleteModal">Batal</Button>
          <Button variant="destructive" @click="deleteItem">Hapus</Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  </div>
</template>