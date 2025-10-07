<script setup>
import {
  Sidebar,
  SidebarContent,
  SidebarHeader,
  SidebarFooter,
  SidebarGroup,
  SidebarGroupLabel,
  SidebarMenu,
  SidebarMenuItem,
  SidebarMenuButton,
} from '@/components/ui/sidebar'
import { Home, Folder } from 'lucide-vue-next'
</script>

<template>
  <Sidebar>
    <SidebarHeader>SINKRONISASI UNIBA-BRI VIRTUAL ACCOUNT</SidebarHeader>
    <SidebarContent>
      <SidebarGroup>
        <SidebarGroupLabel>Main</SidebarGroupLabel>
        <SidebarMenu>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/"> <Home class="mr-2" /><span>Home</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/tagihan-briva"> <Folder class="mr-2" /><span>Tagihan Briva</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/tagihan-brivaCopy">
                <Folder class="mr-2" /><span>Tagihan Briva Copy</span>
              </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/tagihan-manual"> <Folder class="mr-2" /><span>Tagihan Manual</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/mahasiswa"> <Folder class="mr-2" /><span>Mahasiswa</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/jurusan"> <Folder class="mr-2" /><span>Jurusan</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/komponen-biaya"> <Folder class="mr-2" /><span>Komponen Biaya</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/semester-aktif"> <Folder class="mr-2" /><span>Semester Aktif</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/kelas"> <Folder class="mr-2" /><span>Kelas</span> </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
          <SidebarMenuItem>
            <SidebarMenuButton asChild>
              <a href="/student-payments">
                <Folder class="mr-2" /><span>Student Payments</span>
              </a>
            </SidebarMenuButton>
          </SidebarMenuItem>
        </SidebarMenu>
      </SidebarGroup>
    </SidebarContent>
    <SidebarFooter> © 2025 </SidebarFooter>
  </Sidebar>
</template>
