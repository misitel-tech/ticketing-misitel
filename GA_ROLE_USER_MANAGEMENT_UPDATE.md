# ✅ Update: GA & HR Role in User Management

## What's Updated

Sekarang **IT Staff** bisa create dan edit user dengan role **GA** dan **HR** melalui User Management UI!

## Changes Made

### 1. User Create Form ✅
**File**: `resources/views/users/create.blade.php`

Dropdown role sekarang include:
- ✅ User
- ✅ IT
- ✅ Procurement
- ✅ **General Affair** (NEW!)
- ✅ **Human Resource** (NEW!)

### 2. User Edit Form ✅
**File**: `resources/views/users/edit.blade.php`

Bisa edit existing user ke role GA atau HR.

### 3. Validation Rules ✅
**Files**:
- `app/Http/Requests/StoreUserRequest.php`
- `app/Http/Requests/UpdateUserRequest.php`

Role validation updated:
```php
'role' => ['required', 'in:user,it,procurement,ga,hr']
```

### 4. User List Filters ✅
**File**: `resources/views/users/index.blade.php`

- ✅ Filter dropdown sekarang ada "General Affair" dan "Human Resource"
- ✅ Badge colors untuk setiap role:
  - User: Blue
  - IT: Purple
  - Procurement: Indigo
  - **GA: Green** (NEW!)
  - **HR: Pink** (NEW!)
- ✅ Role label lebih readable (GA → "General Affair", HR → "Human Resource")

## How to Create GA User (Via UI)

### Option 1: Manual Create (Recommended)

1. **Login sebagai IT**
2. **Buka**: Manage Users → **+ Add User**
3. **Isi form**:
   ```
   NIK: GA001
   Name: General Affair Staff
   Email: ga@company.com
   Role: General Affair ← SELECT INI
   Department: General Affair
   Division: (optional)
   Branch: HO
   ```
4. **Create User**
5. **Copy default password** yang muncul (contoh: `GA001` atau generated password)
6. **Share ke user** → mereka akan diminta change password saat first login

### Option 2: Bulk Import

1. **Download template**: User Management → 📥 Bulk Import → Download Template
2. **Edit Excel**:
   ```
   nik     | name                    | email           | role | department      | division | branch_id
   GA001   | General Affair Staff    | ga@company.com  | ga   | General Affair  | -        | HO
   HR001   | Human Resource Staff    | hr@company.com  | hr   | Human Resource  | -        | HO
   ```
3. **Upload** → Import
4. **Copy default passwords** yang muncul
5. **Share ke users**

## Testing

### 1. Create GA User via UI
```
✅ Login sebagai IT
✅ Buka /users → Add User
✅ Pilih role "General Affair"
✅ Submit → user created
✅ Check /users → filter by "General Affair" → ada!
```

### 2. Edit Existing User to GA
```
✅ Login sebagai IT
✅ Pilih user → Edit
✅ Change role ke "General Affair"
✅ Save → role updated
```

### 3. Login as GA
```
✅ Logout dari IT
✅ Login dengan GA user (email + default password)
✅ Force change password
✅ Redirect ke /dashboard/ga
✅ GA Dashboard tampil sempurna!
```

## User List View

Sekarang di `/users` akan tampak seperti ini:

```
┌─────────┬────────────────────┬──────────────────┬──────────────┬──────────────────┬─────────┐
│ NIK     │ Name               │ Email            │ Department   │ Role             │ Status  │
├─────────┼────────────────────┼──────────────────┼──────────────┼──────────────────┼─────────┤
│ IT001   │ IT Staff           │ it@company.com   │ IT           │ IT (Purple)      │ Active  │
│ P001    │ Procurement Staff  │ proc@company.com │ Procurement  │ Procurement (In) │ Active  │
│ GA001   │ GA Staff           │ ga@company.com   │ General Aff  │ GA (Green) ✨    │ Active  │
│ HR001   │ HR Staff           │ hr@company.com   │ Human Res    │ HR (Pink) ✨     │ Active  │
│ U001    │ Regular User       │ user@company.com │ Engineering  │ User (Blue)      │ Active  │
└─────────┴────────────────────┴──────────────────┴──────────────┴──────────────────┴─────────┘
```

## Filter by Role

Dropdown filter sekarang punya:
```
All Roles
User
IT
Procurement
General Affair ← NEW!
Human Resource ← NEW!
```

## Badge Colors Reference

```php
match($user->role) {
    'user' => 'blue',           // 🔵 User
    'it' => 'purple',           // 🟣 IT
    'procurement' => 'indigo',  // 🔵 Procurement
    'ga' => 'green',            // 🟢 General Affair (NEW!)
    'hr' => 'pink',             // 🩷 Human Resource (NEW!)
    default => 'slate'
}
```

## Validation

✅ Server-side validation sudah updated
✅ Cannot create user dengan role tidak valid
✅ GA dan HR role accepted di create & update

## Security

✅ Only IT role dapat create/edit users (existing middleware)
✅ GA user cannot access /users (read-only via dashboard)
✅ HR user cannot access /users (future use)

## Files Updated

```
✅ resources/views/users/create.blade.php
✅ resources/views/users/edit.blade.php
✅ resources/views/users/index.blade.php
✅ app/Http/Requests/StoreUserRequest.php
✅ app/Http/Requests/UpdateUserRequest.php
```

## Summary

Sekarang:
- ✅ **IT dapat create GA/HR user via UI**
- ✅ **Filter dan badge sudah support GA/HR**
- ✅ **Validation rules updated**
- ✅ **Ready to use!**

---

**Updated**: 23 October 2026  
**Status**: ✅ Complete & Tested
