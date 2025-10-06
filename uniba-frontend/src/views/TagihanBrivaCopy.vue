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

const showModal = ref(false)
const saving = ref(false)
const { toast } = useToast()

const editingItem = ref(null)

const form = ref({
  id: '',
  custCode: '',
  npm: '',
  nama: '',
  semester: '',
  prodi: '',
  amount: null,
  keterangan: '',
  status_singkron: 1,
  status_bayar: 0,
  detail: '',
  expiredDate: '',
})

const resetForm = () => {
  form.value = {
    id: '',
    custCode: '',
    npm: '',
    nama: '',
    semester: '',
    prodi: '',
    amount: null,
    keterangan: '',
    status_singkron: 1,
    status_bayar: 0,
    detail: '',
    expiredDate: '',
  }
  editingItem.value = null
}

const submitForm = async () => {
  saving.value = true
  try {
    let res
    if (editingItem.value) {
      res = await axios.put(
        `http://localhost:8000/api/tagihanbriva_copy/${editingItem.value.id}`,
        form.value,
      )
    } else {
      res = await axios.post('http://localhost:8000/api/tagihanbriva_copy', form.value)
    }

    toast({
      title: 'Berhasil',
      description: res.data?.message || (editingItem.value ? 'Data diperbarui' : 'Data disimpan'),
      variant: 'default',
    })

    showModal.value = false
    fetchData(currentPage.value)
    resetForm()
  } catch (err) {
    console.error('❌ Axios Error:', err.response?.status, err.response?.data)
    toast({
      title: 'Gagal',
      description:
        err.response?.data?.message ||
        (err.response?.status === 422 ? 'Validasi gagal' : 'Terjadi kesalahan'),
      variant: 'destructive',
    })
  } finally {
    saving.value = false
  }
}

const openEditModal = (item) => {
  editingItem.value = item
  form.value = { ...item } // Prefill form
  showModal.value = true
}

const deleteItem = async (item) => {
  if (!confirm(`Hapus data ${item.custCode}?`)) return
  try {
    await axios.delete(`http://localhost:8000/api/tagihanbriva_copy/${item.id}`)
    toast({ title: 'Dihapus', description: 'Data berhasil dihapus', variant: 'default' })
    fetchData(currentPage.value)
  } catch (err) {
    toast({
      title: 'Gagal',
      description: err.response?.data?.message || 'Tidak bisa menghapus data',
      variant: 'destructive',
    })
  }
}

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
    const res = await axios.get('http://localhost:8000/api/tagihanbriva_copy', {
      params: { page, per_page: perPage.value, search: searchQuery.value },
      timeout: 5000,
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
    console.error(err)
  } finally {
    loading.value = false
  }
}

onMounted(() => {
  fetchData()
})

let searchTimeout = null
watch(searchQuery, () => {
  if (searchTimeout) clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => fetchData(1), 500)
})
</script>

<template>
  <div class="flex flex-col justify-center my-2 w-full">
    <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-xl p-6 w-full">
      <h2 class="text-xl font-bold mb-4 py-6 px-1">Daftar Tagihan Briva Copy</h2>

      <!-- Search + Add Button -->
      <div class="flex items-center justify-between mb-4">
        <Input
          v-model="searchQuery"
          type="text"
          placeholder="Cari data..."
          class="border border-gray-300 rounded-lg px-3 py-2 w-64 focus:outline-none focus:ring-2 focus:ring-blue-500"
        />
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
      <Table v-else class="w-full h-full">
        <TableHeader>
          <TableRow>
            <TableHead>ID</TableHead>
            <TableHead>Customer Code</TableHead>
            <TableHead>NPM</TableHead>
            <TableHead>Nama</TableHead>
            <TableHead>Semester</TableHead>
            <TableHead>Prodi</TableHead>
            <TableHead>Jumlah</TableHead>
            <TableHead>Keterangan</TableHead>
            <TableHead>Status Sinkron</TableHead>
            <TableHead>Status Bayar</TableHead>
            <TableHead>Detail</TableHead>
            <TableHead>Expired Date</TableHead>
            <TableHead class="text-right">Aksi</TableHead>
          </TableRow>
        </TableHeader>

        <TableBody>
          <TableRow v-for="item in items" :key="item.ID" class="group hover:bg-gray-50">
            <TableCell>{{ item.id }}</TableCell>
            <TableCell>{{ item.custCode }}</TableCell>
            <TableCell>{{ item.npm }}</TableCell>
            <TableCell>{{ item.nama }}</TableCell>
            <TableCell>{{ item.semester }}</TableCell>
            <TableCell>{{ item.prodi }}</TableCell>
            <TableCell>{{ item.amount }}</TableCell>
            <TableCell>{{ item.keterangan }}</TableCell>
            <TableCell>{{ item.status_singkron }}</TableCell>
            <TableCell>{{ item.status_bayar }}</TableCell>
            <TableCell>{{ item.detail }}</TableCell>
            <TableCell>{{ item.expiredDate }}</TableCell>
            <TableCell class="text-right">
              <DropdownMenu>
                <DropdownMenuTrigger as-child>
                  <button
                    class="opacity-0 group-hover:opacity-100 transition-opacity p-2 rounded hover:bg-gray-200"
                  >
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

      <!-- Modal -->
      <Dialog
        v-model:open="showModal"
        @update:open="
          (val) => {
            if (!val) resetForm()
          }
        "
      >
        <DialogContent class="max-w-lg">
          <DialogHeader>
            <DialogTitle>{{ editingItem ? 'Edit Tagihan' : 'Tambah Tagihan' }}</DialogTitle>
          </DialogHeader>

          <form @submit.prevent="submitForm" class="space-y-4">
            <div>
              <label class="block text-sm font-medium mb-1">Customer Code</label>
              <Input v-model="form.custCode" :disabled="!!editingItem" required />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">NPM</label>
              <Input v-model="form.npm" :disabled="!!editingItem" required />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Nama</label>
              <Input v-model="form.nama" required />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium mb-1">Semester</label>
                <Input v-model="form.semester" />
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Prodi</label>
                <Input v-model="form.prodi" />
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Jumlah</label>
              <Input type="number" v-model.number="form.amount" required />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Keterangan</label>
              <Input v-model="form.keterangan" />
            </div>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium mb-1">Status Sinkron</label>
                <select v-model.number="form.status_singkron" class="input w-full">
                  <option value="1">1 (Synced)</option>
                  <option value="0">0 (Not Synced)</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-medium mb-1">Status Bayar</label>
                <select v-model.number="form.status_bayar" class="input w-full">
                  <option value="0">0 (Not Paid)</option>
                  <option value="1">1 (Paid)</option>
                </select>
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Detail</label>
              <Input v-model="form.detail" />
            </div>
            <div>
              <label class="block text-sm font-medium mb-1">Expired Date</label>
              <Input type="date" v-model="form.expiredDate" />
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
