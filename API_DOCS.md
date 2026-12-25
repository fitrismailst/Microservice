# Dokumentasi API SIPENGKO (Backend)

**Base URL:** `http://127.0.0.1:8000/api`

**Header Wajib (Semua Endpoint):**
- `Accept: application/json`
- `Authorization: Bearer <TOKEN>` *(khusus endpoint yang butuh login)*

---

## 1. Autentikasi (SSO & Staff)

| Method | Endpoint | Auth | Body / Payload | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/auth/login/mahasiswa` | Public | JSON: `{"nim": "2321300001"}` | Login mahasiswa via SSO UNUJA, return token + status `is_pengurus` |
| `POST` | `/auth/login/staff` | Public | JSON: `{"id_penduduk": "ADM-FT-01"}` | Login staf (`ADM-FT-01`, `DOS-FT-01`, `DEK-FT-01`) |
| `GET` | `/auth/me` | Bearer | - | Cek profil & hak akses *real-time* (tanpa perlu relogin saat SK di-ACC) |
| `POST` | `/auth/logout` | Bearer | - | Hapus token aktif |

---

## 2. Aktivasi & Verifikasi SK Pengurus

| Method | Endpoint | Role | Body / Payload | Keterangan |
| :--- | :--- | :--- | :--- | :--- |
| `GET` | `/ormawas` | Login | - | Daftar Ormawa untuk dropdown form SK |
| `POST` | `/sk/submit` | Mahasiswa | **Multipart Form:** `ormawa_id`, `periode`, `file_sk` (PDF, max 2MB) | Upload SK kepengurusan |
| `GET` | `/sk/my-status` | Mahasiswa | - | Riwayat & status pengajuan SK milik mahasiswa |
| `GET` | `/admin/sk` | Admin | Query opsional: `?status=pending` | Daftar semua pengajuan SK |
| `POST` | `/admin/sk/{id}/verify` | Admin | JSON: `{"status": "approved\|rejected\|revoked", "catatan_admin": "..."}` | Verifikasi SK (jika `approved`, akses pengurus langsung aktif) |

---

## 3. Pengajuan & Persetujuan Proposal Berjenjang

### A. Pengurus Ormawa *(Wajib SK `approved`)*
| Method | Endpoint | Body / Payload | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/ormawa/proposals` | - | Daftar proposal Ormawa + riwayat log ACC |
| `POST` | `/ormawa/proposals` | **Multipart Form:** `judul_kegiatan`, `deskripsi`, `tanggal_pelaksanaan` (`YYYY-MM-DD`), `anggaran`, `file_proposal` (PDF, max 5MB) | Ajukan proposal baru ke Pembina |
| `POST` | `/ormawa/proposals/{id}/resubmit` | **Multipart Form:** `file_proposal` (PDF, max 5MB) | Upload ulang jika status `revision_pembina` atau `revision_dekan` |
| `GET` | `/ormawa/proposals/{id}/download-final` | - | Unduh berkas disposisi final untuk BAUAK (khusus status `approved_dekan`) |

### B. Pembina *(Tahap 1)*
| Method | Endpoint | Body / Payload | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/pembina/proposals` | - | Daftar proposal berstatus `submitted` dari Ormawa binaannya |
| `POST` | `/pembina/proposals/{id}/review` | JSON: `{"aksi": "approved\|revision\|rejected", "catatan": "..."}` | Review tahap 1 (`approved` → lanjut ke Dekan) |

### C. Dekan *(Tahap 2 + Berkas Final BAUAK)*
| Method | Endpoint | Body / Payload | Keterangan |
| :--- | :--- | :--- | :--- |
| `GET` | `/dekan/proposals` | - | Daftar proposal berstatus `approved_pembina` |
| `POST` | `/dekan/proposals/{id}/review` | **Multipart Form:** `aksi` (`approved\|revision\|rejected`), `catatan`, `file_final` (PDF wajib jika `approved`) | Review tahap 2 & unggah berkas final BAUAK |

---

## 4. Alur Status Proposal
`submitted` → `approved_pembina` *(atau `revision_pembina`)* → `approved_dekan` *(atau `revision_dekan`)* → Siap unduh untuk BAUAK.
