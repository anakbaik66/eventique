# Eventique Revision - Next Steps (PHASE 2 & 3)

**Status**: Phase 1 completed. Phase 2 & 3 ready for implementation.  
**Last Updated**: 27 Januari 2026

---

## 🎯 PRIORITY ACTIONS - PHASE 2

### 1. DELETE View Folders & Files

#### 1.1 Delete entire vendor_request views folder:
```bash
Delete: application/views/vendor_request/
Files to remove:
- my_requests.php
- vendor_requests.php
- vendor_requests_simple.php
- admin_requests.php
```

**Impact**: Routes vendor_request/* will error, but controllers already redirect anyway

#### 1.2 Delete entire review views folder:
```bash
Delete: application/views/review/
Files to remove:
- create.php
- my_reviews.php
- vendor_reviews.php
- admin_reviews.php (if exists)
```

**Impact**: Routes review/* will error, but controllers already redirect anyway

#### 1.3 Delete vendor views for deprecated features:
```bash
Delete from application/views/vendor/:
- my_events.php
- orders.php
- deliverables.php
- upload_deliverable.php
```

**Impact**: Vendor.php methods already redirect, so no functional impact

---

### 2. UPDATE Dashboard Views

#### 2.1 Update views/customer_dashboard/index.php:
**REMOVE sections**:
- Any "Vendor Requests" statistics card
- Any "Recent Requests" list
- Any "Pending Approvals" section
- Any links to vendor_request routes

**KEEP sections**:
- Event statistics (total, upcoming, draft)
- Checklist progress (tasks done/total)
- Budget summary
- Recent events

**Example removal**:
```php
// REMOVE this section:
<?php if (!empty($request_stats)): ?>
    <div class="stat-card">
        <h3><?= $request_stats['pending']; ?></h3>
        <p>Pending Requests</p>
    </div>
<?php endif; ?>

// REMOVE this section:
<?php foreach ($recent_requests as $req): ?>
    <!-- Request list markup -->
<?php endforeach; ?>
```

#### 2.2 Update views/vendor_dashboard/index.php:
**REMOVE sections**:
- "Incoming Requests" card/section
- "Recent Reviews" list
- Links to vendor_request/vendor_requests
- Links to review/vendor_reviews
- Review statistics (avg rating, total reviews)

**KEEP sections**:
- Vendor profile info
- Portfolio/services description
- Contact information

**Example removal**:
```php
// REMOVE:
<div class="card">
    <h5>Incoming Requests</h5>
    <a href="<?= base_url('vendor_request/vendor_requests'); ?>">
        <i class="bi bi-inbox"></i>Lihat
    </a>
</div>

// REMOVE:
<div class="review-list">
    <?php foreach ($recent_reviews as $review): ?>
        <!-- Review items -->
    <?php endforeach; ?>
</div>
```

#### 2.3 Update views/vendor_dashboard/profile.php:
**REMOVE sections**:
- "Request Summary" statistics
- "Review Statistics" section
- Links to vendor_request routes
- Links to review routes

**KEEP sections**:
- Vendor profile info
- Edit button for profile
- Contact details
- Services description

---

### 3. Verify Models for Orphaned Methods

#### 3.1 Check Vendor_model.php:
```php
// SEARCH FOR and verify:
- public function get_events($vendor_id) 
  // If only used in deleted Vendor.php methods, can remove
  // If used elsewhere, must keep

- public function get_requests($vendor_id)
  // If exists, check if used anywhere
  // If not, remove

- Any method with 'request' in name
  // Review and remove if not used
```

#### 3.2 Check Budget_model.php:
```php
// SEARCH FOR:
- public function get_by_vendor_request()
  // If exists, remove - not needed anymore

- Any reference to vendor_request
  // Remove if found
```

#### 3.3 Check Event_vendor_model.php:
```php
// KEEP ALL methods:
- add_vendor()
- remove()
- get_by_event()
- vendor_exists_in_event()
- get_vendor_event()

// These are used for planning vendors in events (not requests)
```

---

### 4. Update Routes (if needed)

**File**: `application/config/routes.php`

**Actions**:
1. Keep existing routes for working features
2. Comment out or remove routes for:
   - `vendor_request/*`
   - `review/*`
   - `vendor/my_events`
   - `vendor/orders`
   - `vendor/deliverables`
   - `vendor/upload_deliverable`

**Example**:
```php
// REMOVE or COMMENT OUT:
$route['vendor_request/(:any)'] = 'vendor_request/$1';
$route['review/(:any)'] = 'review/$1';
$route['vendor/orders'] = 'vendor/orders';

// KEEP:
$route['vendor/(:any)'] = 'vendor/$1';
$route['event/(:any)'] = 'event/$1';
$route['budget/(:any)'] = 'budget/$1';
```

**Note**: Since Vendor_request & Review already redirect, removing routes is optional but recommended

---

## 🔄 PHASE 3 - Database Migration

**BEFORE running migration, BACKUP your database!**

### Step 1: Backup Database
```bash
# MySQL Backup
mysqldump -u root -p eventique > eventique_backup_20260127.sql

# PhpMyAdmin: Export database
```

### Step 2: Run Migration Script
```bash
# Option A: MySQL command line
mysql -u root -p eventique < database/migrate_remove_payment_features.sql

# Option B: PhpMyAdmin
Upload and run: database/migrate_remove_payment_features.sql
```

### Step 3: Verify Migration Results
```sql
-- Check that tables are gone:
SELECT TABLE_NAME 
FROM INFORMATION_SCHEMA.TABLES 
WHERE TABLE_SCHEMA = 'eventique' 
ORDER BY TABLE_NAME;

-- Should NOT show:
-- - vendor_request
-- - vendor_deliverable
-- - review_vendor

-- Should still show:
-- - user
-- - vendor
-- - event
-- - event_vendor (or event_planned_vendor)
-- - budget
-- - checklist
-- - gallery
-- - tema
-- - etc.
```

---

## ✅ TESTING CHECKLIST - PHASE 4

### After making all changes, test these flows:

#### User Flow:
- [ ] User login → OK
- [ ] User create event → OK
- [ ] User browse vendors → OK
- [ ] User add vendor to event → OK
- [ ] User remove vendor from event → OK
- [ ] User create budget item → OK
- [ ] User edit budget item → OK
- [ ] User create checklist → OK
- [ ] User mark checklist done → OK
- [ ] User view dashboard → OK (no request/review stats)
- [ ] User access vendor_request/* → Redirect dengan pesan
- [ ] User access review/* → Redirect dengan pesan

#### Vendor Flow:
- [ ] Vendor login → OK
- [ ] Vendor edit profile → OK
- [ ] Vendor apply to be vendor → OK
- [ ] Vendor view profile → OK
- [ ] Vendor try vendor_request/vendor_requests → Redirect
- [ ] Vendor try review/vendor_reviews → Redirect

#### Admin Flow:
- [ ] Admin login → OK
- [ ] Admin verify vendor → OK
- [ ] Admin browse events → OK
- [ ] Admin try vendor_request/admin_requests → Redirect
- [ ] Admin try review/admin_reviews → Redirect

#### System Flow:
- [ ] No vendor_request table exists
- [ ] No vendor_deliverable table exists
- [ ] No review_vendor table exists
- [ ] No payment processing anywhere
- [ ] No WhatsApp integration
- [ ] No auto-booking flows

---

## 📋 IMPLEMENTATION SEQUENCE

### Week 1: View Cleanup
1. Delete vendor_request views folder
2. Delete review views folder
3. Delete deprecated vendor views
4. Update customer_dashboard view
5. Update vendor_dashboard views
6. Test view rendering (no errors)

### Week 2: Model & Route Cleanup
1. Review & clean Vendor_model.php
2. Review & clean Budget_model.php
3. Update routes.php if needed
4. Full system test

### Week 3: Database Migration
1. Final backup
2. Run migration script
3. Verify tables deleted
4. Run full system test
5. Deploy to production

---

## 🚨 TROUBLESHOOTING

### Issue: Views still show request/review elements
**Solution**: Double-check that view files are updated. Use search to find remnants:
```php
// Search in views for:
- vendor_request
- review
- incoming_requests
- pending_approvals
```

### Issue: Controllers still trying to load old models
**Solution**: Verify Review.php and Vendor_request.php have been updated. Check constructor:
```php
// Should NOT load these:
$this->load->model('Vendor_request_model');
$this->load->model('Review_model');
```

### Issue: Old routes still working
**Solution**: Verify routes.php is updated and cache cleared (if using)

### Issue: Database migration fails
**Solution**: Check for foreign key constraints. Migration script handles this with:
```sql
ALTER TABLE `vendor_request` DROP FOREIGN KEY IF EXISTS `fk_vendor_request_user`;
```

---

## 📞 QUESTIONS & SUPPORT

If you encounter any issues during implementation:

1. Check REVISION_STATUS.md for overall status
2. Check IMPLEMENTATION_CHECKLIST.md for detailed changes
3. Check REVISION_STRATEGY.md for philosophy behind changes
4. Review code in controllers - already updated with helpful comments

---

## 🎉 SUCCESS CRITERIA

System is ready when:
✅ All core features work (event, budget, checklist, vendor search)  
✅ No payment/booking flows exist  
✅ No vendor_request system  
✅ No review/rating system  
✅ All views are clean and updated  
✅ Database is migrated and cleaned  
✅ All tests pass  
✅ Deployment successful  

