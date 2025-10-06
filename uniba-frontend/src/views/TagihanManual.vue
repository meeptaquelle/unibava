<script setup>
import { ref, onMounted, watch } from 'vue'
import axios from 'axios'
import {
  Table,
  TableHeader,
  TableBody,
  TableRow,
  TableHead,
  TableCell,
} from '@/components/ui/table'
import { Dialog, DialogContent, DialogHeader, DialogTitle } from '@/components/ui/dialog'
import { Button } from '@/components/ui/button'
import {
  DropdownMenu,
  DropdownMenuTrigger,
  DropdownMenuContent,
  DropdownMenuItem,
} from '@/components/ui/dropdown-menu'
import { ChevronLeft, ChevronRight, Plus, MoreHorizontal } from 'lucide-vue-next'
import { useToast } from '@/components/ui/toast'
import { Input } from '@/components/ui/input'

const { toast } = useToast()

// Modal & Form
const showModal = ref(false)
const saving = ref(false)
const editingItem = ref(null)

const form = ref({
  id: '',
  nama: '',
  jenis_bayar: '',
  jumlah_harus_bayar: '',
  jumlah_sudah_bayar: '',
  jumlah_belum_bayar: '',
  semester: '',
  status_singkron: 0,
})

const resetForm = () => {
  form.value = {
    id: '',
    nama: '',
    jenis_bayar: '',
    jumlah_harus_bayar: '',
    jumlah_sudah_bayar: '',
    jumlah_belum_bayar: '',
    semester: '',
    status_singkron: 0,
  }
  editingItem.value = null
}

const submitForm = async () => {
  saving.value = true
  try {
    let res
    if (editingItem.value) {
      res = await axios.put(
        `http://localhost:8000/api/tagihan_manual/${editingItem.value.id}`,
        form.value,
      )
    } else {
      res = await axios.post('http://localhost:8000/api/tagihan_manual', form.value)
    }

    toast({
      title: 'Sukses',
      description: editingItem.value ? 'Data diperbarui' : 'Data ditambahkan',
    })

    showModal.value = false
    fetchData(currentPage.value)
    resetForm()
  } catch (err) {
    console.error(err)
    toast({ title: 'Gagal', description: 'Terjadi kesalahan', variant: 'destructive' })
  } finally {
    saving.value = false
  }
}

const openEditModal = (item) => {
  editingItem.value = item
  form.value = { ...item }
  showModal.value = true
}

const deleteItem = async (item) => {
  if (!confirm(`Hapus data ${item.nama}?`)) return
  try {
    await axios.delete(`http://localhost:8000/api/tagihan_manual/${item.id}`)
    toast({ title: 'Dihapus', description: 'Data berhasil dihapus' })
    fetchData(currentPage.value)
  } catch (err) {
    toast({ title: 'Gagal', description: 'Tidak bisa menghapus data', variant: 'destructive' })
  }
}

// Table Data
const items = ref([])
const loading = ref(false)
const error = ref(null)
const meta = ref({
  current_page: 1,
  last_page: 1,
  next_page_url: null,
  prev_page_url: null,
})
const currentPage = ref(1)
const perPage = ref(50)
const searchQuery = ref('')

const fetchData = async (page = 1) => {
  loading.value = true
  error.value = null
  try {
    const res = await axios.get('http://localhost:8000/api/tagihan_manual', {
      params: { page, per_page: perPage.value, search: searchQuery.value },
    })
    items.value = res.data.data
    meta.value = {
      current_page: res.data.current_page,
      last_page: res.data.last_page,
      next_page_url: res.data.next_page_url,
      prev_page_url: res.data.prev_page_url,
    }
    currentPage.value = res.data.current_page
  } catch (err) {
    error.value = 'Failed to load data.'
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
</script>

<template>
  <div class="flex flex-col justify-center my-2 w-full">
    <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-xl p-6 w-full">
      <h2 class="text-xl font-bold mb-4 py-6 px-1">Daftar Tagihan Manual</h2>

      <!-- Search + Add -->
      <div class="flex items-center justify-between mb-4">
        <Input v-model="searchQuery" type="text" placeholder="Cari nama / NIM..." class="w-64" />
        <Button
          @click="
            () => {
              resetForm()
              showModal = true
            }
          "
          class="bg-blue-500 hover:bg-blue-600"
        >
          <Plus class="w-4 h-4" /> Tambah
        </Button>
      </div>

      <!-- Loading / Error -->
      <div v-if="loading" class="text-center py-4">Loading...</div>
      <div v-else-if="error" class="text-center py-4 text-red-500">{{ error }}</div>

      <!-- Table -->
      <Table v-else>
        <TableHeader>
          <TableRow>
            <TableHead>ID</TableHead>
            <TableHead>Nama</TableHead>
            <TableHead>Jenis Bayar</TableHead>
            <TableHead>Harus Bayar</TableHead>
            <TableHead>Sudah Bayar</TableHead>
            <TableHead>Belum Bayar</TableHead>
            <TableHead>Semester</TableHead>
            <TableHead>Status Singkron</TableHead>
            <TableHead class="text-right">Aksi</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-for="item in items" :key="item.id" class="group hover:bg-gray-50">
            <TableCell>{{ item.id }}</TableCell>
            <TableCell>{{ item.nama }}</TableCell>
            <TableCell>{{ item.jenis_bayar }}</TableCell>
            <TableCell>{{ item.jumlah_harus_bayar }}</TableCell>
            <TableCell>{{ item.jumlah_sudah_bayar }}</TableCell>
            <TableCell>{{ item.jumlah_belum_bayar }}</TableCell>
            <TableCell>{{ item.semester }}</TableCell>
            <TableCell>{{ item.status_singkron }}</TableCell>
            <TableCell class="text-right">
              <DropdownMenu>
                <DropdownMenuTrigger as-child>
                  <button class="opacity-0 group-hover:opacity-100 p-2 rounded hover:bg-gray-200">
                    <MoreHorizontal class="w-4 h-4" />
                  </button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                  <DropdownMenuItem @click="openEditModal(item)">Edit</DropdownMenuItem>
                  <DropdownMenuItem class="text-red-600" @click="deleteItem(item)">
                    Delete
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>

      <!-- Modal Form -->
      <Dialog
        v-model:open="showModal"
        @update:open="
          (val) => {
            if (!val) resetForm()
          }
        "
      >
        <DialogContent>
          <DialogHeader>
            <DialogTitle>{{ editingItem ? 'Edit Tagihan' : 'Tambah Tagihan' }}</DialogTitle>
          </DialogHeader>

          <form @submit.prevent="submitForm" class="space-y-4">
            <div>
              <label>Nama</label>
              <Input v-model="form.nama" required />
            </div>
            <div>
              <label>Jenis Bayar</label>
              <Input v-model="form.jenis_bayar" required />
            </div>
            <div>
              <label>Jumlah Harus Bayar</label>
              <Input v-model.number="form.jumlah_harus_bayar" required />
            </div>
            <div>
              <label>Jumlah Sudah Bayar</label>
              <Input v-model.number="form.jumlah_sudah_bayar" />
            </div>
            <div>
              <label>Jumlah Belum Bayar</label>
              <Input v-model.number="form.jumlah_belum_bayar" />
            </div>
            <div>
              <label>Semester</label>
              <Input v-model="form.semester" />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Status Sinkron</label>
              <select v-model.number="form.status_singkron" class="input w-full">
                <option value="0">0 (Tidak Sinkron)</option>
                <option value="1">1 (Sinkron)</option>
              </select>
            </div>

            <div class="flex justify-end gap-2 pt-4">
              <Button type="button" variant="outline" @click="showModal = false">Cancel</Button>
              <Button type="submit" :disabled="saving">
                {{ saving ? 'Saving...' : editingItem ? 'Update' : 'Save' }}
              </Button>
            </div>
          </form>
        </DialogContent>
      </Dialog>

      <!-- Pagination -->
      <div class="flex items-center justify-between mt-4 p-6">
        <Button
          variant="outline"
          size="sm"
          :disabled="!meta.prev_page_url"
          @click="fetchData(currentPage - 1)"
        >
          <ChevronLeft class="w-4 h-4" /> Prev
        </Button>
        <span class="text-sm"> Page {{ meta.current_page }} of {{ meta.last_page }} </span>
        <Button
          variant="outline"
          size="sm"
          :disabled="!meta.next_page_url"
          @click="fetchData(currentPage + 1)"
        >
          Next <ChevronRight class="w-4 h-4" />
        </Button>
      </div>
    </div>
  </div>
</template>
