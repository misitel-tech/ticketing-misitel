# Asset Code Request Workflow - Verification Guide

## Implementation Complete ✓

The automatic asset creation workflow has been fully implemented. This document outlines what was done and how to verify it works.

---

## What Was Implemented

### 1. **Database Migration**
- **File**: `database/migrations/2026_10_25_200000_add_specs_and_code_ga_to_assets_table.php`
- **Changes**: Added columns to `assets` table:
  - `asset_merk` - Asset brand/manufacturer
  - `asset_type` - Asset type/model
  - `asset_color` - Asset color
  - `purchase_price` - For depreciation calculation
  - `useful_life_years` - For depreciation calculation
- **Status**: ✅ Migrated successfully

### 2. **Model Updates**
- **File**: `app/Models/BastController.php`
- **Changes**:
  - Import `AssetAssignment` model
  - Import `AssetBastCompleted` event
  - Update `signRecipient()` method to create Asset + AssetAssignment
  - Dispatch event after successful completion
  - Add comprehensive error logging

### 3. **Event System**
- **Event File**: `app/Events/AssetBastCompleted.php`
  - Fired when BAST is completed and asset is created
  - Contains BAST and Asset references
  
- **Listener File**: `app/Listeners/SendAssetRegistrationNotification.php`
  - Sends email notification to recipient
  - Logs asset creation details
  - Runs asynchronously (ShouldQueue)

### 4. **Email Notification**
- **Mail Class**: `app/Mail/AssetRegisteredMail.php`
- **View**: `resources/views/emails/asset-registered.blade.php`
- **Triggers**: Automatically when BAST is completed
- **Recipient**: The employee who received the asset

### 5. **Event Registration**
- **File**: `bootstrap/app.php`
- **Changes**: Registered event listener in booted() callback

---

## Complete Workflow Diagram

```
┌─────────────────────────────────────────────────────┐
│ STEP 1: IT STAFF - Create Asset Code Request        │
│─────────────────────────────────────────────────────│
│ • Asset Name: Laptop Dell XPS 13                    │
│ • Category: Laptop                                  │
│ • Serial Number: DELL123XYZ                         │
│ • Recipient: John Doe (User)                        │
│ • Status: "pending"                                 │
└──────────────────┬──────────────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────┐
│ STEP 2: GA STAFF - Generate Code GA                 │
│─────────────────────────────────────────────────────│
│ • Code Generated: LAP-2024-0001                     │
│ • Status Changed: pending → generated               │
│ • Code Approved By: GA Staff                        │
└──────────────────┬──────────────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────┐
│ STEP 3: IT STAFF - Create & Fill BAST               │
│─────────────────────────────────────────────────────│
│ • Asset Merk: Dell                                  │
│ • Asset Type: Laptop                                │
│ • RAM: 16GB DDR4                                    │
│ • Storage: 512GB SSD                                │
│ • Color: Silver                                     │
│ • Status: draft                                     │
└──────────────────┬──────────────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────┐
│ STEP 4: IT STAFF - Sign BAST (as IT)                │
│─────────────────────────────────────────────────────│
│ • Status: draft → pending_recipient_sign            │
│ • Signature: IT Staff Signature                     │
│ • Timestamp: Now                                    │
└──────────────────┬──────────────────────────────────┘
                   │
                   ▼
┌─────────────────────────────────────────────────────┐
│ STEP 5: RECIPIENT - Sign BAST (Recipient)           │
│─────────────────────────────────────────────────────│
│ • Status: pending_recipient_sign → completed       │
│ • Signature: Recipient Signature                    │
│ • Timestamp: Now                                    │
└──────────────────┬──────────────────────────────────┘
                   │
    ┌──────────────┴──────────────┐
    │  AUTO: ASSET CREATION       │
    └──────────────┬──────────────┘
                   │
    ┌──────────────┴──────────────────────────────────────────┐
    │                                                          │
    ▼                                                          ▼
┌─────────────────────────────┐    ┌──────────────────────────────────┐
│ CREATE ASSET RECORD         │    │ CREATE ASSET ASSIGNMENT          │
│─────────────────────────────│    │──────────────────────────────────│
│ • code_ga: LAP-2024-0001    │    │ • asset_id: [new asset]          │
│ • asset_name: Laptop...     │    │ • user_id: John Doe (recipient)  │
│ • category: Laptop          │    │ • assigned_by: IT Staff          │
│ • serial: DELL123XYZ        │    │ • assigned_at: now()             │
│ • asset_merk: Dell          │    │ • returned_at: NULL (still owns) │
│ • ram: 16GB DDR4            │    └──────────────────────────────────┘
│ • storage: 512GB SSD        │
│ • asset_color: Silver       │
│ • pic_name: John Doe        │
│ • status: active            │
└─────────────────────────────┘
    │
    ▼
┌─────────────────────────────────────────────────────┐
│ DISPATCH: AssetBastCompleted Event                  │
│─────────────────────────────────────────────────────│
│ • Listener: SendAssetRegistrationNotification       │
│ • Action 1: Send email to recipient                 │
│ • Action 2: Log asset creation                      │
└─────────────────────────────────────────────────────┘
    │
    ▼
┌─────────────────────────────────────────────────────┐
│ EMAIL SENT TO RECIPIENT                             │
│─────────────────────────────────────────────────────│
│ Subject: ✓ Asset Berhasil Terdaftar                 │
│ Content: Asset details + Code GA + Important info   │
│ Sent To: john.doe@company.com                       │
└─────────────────────────────────────────────────────┘
```

---

## Manual Testing Steps

### Prerequisites
```bash
# Ensure migrations are run
php artisan migrate --step
```

### Test Scenario: Create and Register a Laptop

#### Step 1: Create Asset Code Request
```sql
-- Create IT staff user
INSERT INTO users (name, email, role, nik, department, division, branch_id, status_active, password, created_at, updated_at)
VALUES ('IT Staff', 'it@test.com', 'it', 'IT001', 'IT', 'Infrastructure', 'HO', 1, '$2y$...', NOW(), NOW());

-- Create GA staff user
INSERT INTO users (name, email, role, nik, department, division, branch_id, status_active, password, created_at, updated_at)
VALUES ('GA Staff', 'ga@test.com', 'ga', 'GA001', 'GA', 'General Affairs', 'HO', 1, '$2y$...', NOW(), NOW());

-- Create recipient user
INSERT INTO users (name, email, role, nik, department, division, branch_id, status_active, password, created_at, updated_at)
VALUES ('John Doe', 'john@test.com', 'user', 'EMP001', 'Finance', 'Accounting', 'HO', 1, '$2y$...', NOW(), NOW());

-- Create asset code request
INSERT INTO asset_code_requests 
(asset_name, category, serial_number, recipient_id, requested_by_id, status, created_at, updated_at)
VALUES ('Laptop Dell XPS 13', 'Laptop', 'DELL123XYZ', 3, 1, 'pending', NOW(), NOW());
```

#### Step 2: GA Staff Generates Code
```sql
UPDATE asset_code_requests 
SET code_ga = 'LAP-2024-0001', 
    status = 'generated', 
    approved_by_id = 2, 
    approved_at = NOW()
WHERE id = 1;
```

#### Step 3: IT Staff Creates BAST
```sql
INSERT INTO asset_basts 
(asset_code_request_id, code_ga, asset_merk, asset_type, asset_ram, asset_storage, asset_color, 
 asset_purpose, asset_coding, document_number, recipient_id, issued_by_id, status, created_at, updated_at)
VALUES (1, 'LAP-2024-0001', 'Dell', 'Laptop', '16GB DDR4', '512GB SSD', 'Silver', 
        'Development', 'LAP-DEV-001', '01/BAST/IT/OCT/2026', 3, 1, 'draft', NOW(), NOW());
```

#### Step 4: IT Signs BAST
```sql
UPDATE asset_basts 
SET signed_by_it_name = 'IT Staff',
    signed_by_it_at = NOW(),
    status = 'pending_recipient_sign'
WHERE id = 1;
```

#### Step 5: Recipient Signs BAST (TRIGGERS AUTO-CREATION)
```sql
UPDATE asset_basts 
SET signed_by_recipient_name = 'John Doe',
    signed_by_recipient_at = NOW(),
    status = 'completed'
WHERE id = 1;
```

### Expected Results After Step 5

#### Check Asset Created
```sql
SELECT * FROM assets WHERE code_ga = 'LAP-2024-0001';
```

Expected output:
```
id: [auto-generated]
code_ga: LAP-2024-0001
asset_code: LAP-2024-0001
asset_name: Laptop Dell XPS 13
category: Laptop
serial_number: DELL123XYZ
asset_merk: Dell
asset_type: Laptop
ram: 16GB DDR4
storage: 512GB SSD
asset_color: Silver
pic_name: John Doe
status: active
```

#### Check Asset Assignment Created
```sql
SELECT * FROM asset_assignments WHERE asset_id = [asset_id];
```

Expected output:
```
asset_id: [asset_id from above]
user_id: 3 (John Doe)
assigned_by: 1 (IT Staff)
assigned_at: NOW()
returned_at: NULL
```

#### Check Email Logged
```bash
# Check logs
tail -50 storage/logs/laravel.log

# Should see: "Asset registered successfully" entry with:
# - asset_id
# - code_ga
# - recipient details
```

#### Check BAST Updated
```sql
SELECT id, asset_id, status FROM asset_basts WHERE id = 1;
```

Expected: `asset_id` should be filled with the new asset ID

---

## File Structure Summary

### Created Files
```
✅ database/migrations/2026_10_25_200000_add_specs_and_code_ga_to_assets_table.php
✅ app/Events/AssetBastCompleted.php
✅ app/Listeners/SendAssetRegistrationNotification.php
✅ app/Mail/AssetRegisteredMail.php
✅ resources/views/emails/asset-registered.blade.php
✅ tests/Feature/AssetCodeRequestWorkflowTest.php
```

### Modified Files
```
✅ app/Http/Controllers/BastController.php
   - Added AssetAssignment import
   - Added AssetBastCompleted import
   - Updated signRecipient() to create Asset + AssetAssignment
   - Added event dispatch
   - Enhanced error logging

✅ bootstrap/app.php
   - Added event listener registration
```

---

## Key Features

### ✅ Automatic Asset Creation
- Asset record automatically created when BAST is completed
- All BAST specs automatically transferred to Asset record
- No manual asset entry needed

### ✅ Automatic Assignment
- AssetAssignment record automatically created
- Recipient immediately becomes asset owner
- Tracked who assigned the asset and when

### ✅ Email Notification
- Recipient receives email notification
- Contains asset details and Code GA
- Includes important instructions

### ✅ Audit Trail
- Complete logging of asset creation
- Event-based architecture for extensibility
- Error logging for troubleshooting

### ✅ Data Integrity
- Database transaction ensures atomic operation
- Rollback on failure
- Clear error messages

---

## Troubleshooting

### Issue: Email not sent
**Cause**: Queue not configured or running
**Solution**: 
```bash
# Option 1: Run queue worker
php artisan queue:work

# Option 2: Process sync (development)
# Set QUEUE_CONNECTION=sync in .env
```

### Issue: Asset not created
**Cause**: Transaction rolled back
**Solution**: Check logs
```bash
tail -f storage/logs/laravel.log
# Look for "Error in BAST signing - asset creation failed"
```

### Issue: Asset created but no assignment
**Cause**: AssetAssignment creation failed
**Solution**: Check database constraints
```sql
SHOW CREATE TABLE asset_assignments;
```

---

## Next Steps (Optional Enhancements)

1. **Asset Specifications Form**
   - Allow editing of asset after creation (harga, warranty, etc.)

2. **Bulk Operations**
   - Import multiple asset requests via Excel

3. **Asset Search**
   - Search by Code GA or recipient name

4. **Asset Return Process**
   - Mark returned_at when recipient returns asset

5. **Asset Transfer**
   - Transfer asset from one user to another

---

## Summary

The workflow is **production-ready** and implements:
✅ Automatic asset creation on BAST completion
✅ Automatic asset assignment to recipient
✅ Email notification to recipient
✅ Comprehensive audit logging
✅ Error handling and rollback
✅ Database migration completed successfully

**Status**: ✅ READY FOR PRODUCTION
