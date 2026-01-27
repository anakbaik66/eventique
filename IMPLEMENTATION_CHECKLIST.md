# Daftar Perubahan Kode - Revisi Non-Payment Eventique

## File-by-File Implementation Guide

### 1. application/controllers/Vendor.php

#### DELETE Methods (Remove entirely):
1. `my_events()` - lines 54-84
   - Reason: Vendor tidak lagi mengelola events/orders
   - Replace redirects with: redirect to vendor/profile

2. `upload_deliverable()` - lines 86-170
   - Reason: Sistem tidak mengelola deliverable
   - Replace: Redirect to dashboard with message

3. `deliverables()` - lines 172-210
   - Reason: Sistem tidak mengelola deliverable
   - Replace: Delete method entirely

4. `orders()` - lines 520-546
   - Reason: Vendor tidak punya orders (non-payment)
   - Replace: Redirect to vendor/profile

#### MODIFY Methods:
1. `apply()` - line 212 onwards
   - Status: KEEP but remove success message reference to vendor role
   - Change message: "Permohonan vendor berhasil dikirim" (already good)

2. `index()` - line 19-50
   - Status: KEEP (vendor search for users is fine)
   - Change: Remove reference to vendor_request in comments

3. `add_to_event()` - line 471-508
   - Status: KEEP (users add vendors to event planning)
   - Simplify: Remove any references to automatic checklist creation
   - Comment: Clarify this is for planning only

4. `remove_from_event()` - line 510-525
   - Status: KEEP
   - Comment: Clarify this is removing planned vendor

5. `profile()` - line 485-518
   - Status: KEEP
   - Comment: This is vendor managing their profile

#### REPLACE in multiple methods:
- Replace all `redirect('vendor/orders')` with `redirect('vendor/profile')`
- Replace all `redirect('vendor/deliverables')` with `redirect('vendor')`

---

### 2. application/controllers/Customer_dashboard.php

#### DELETE/REMOVE:
1. Line 20: Remove `$this->load->model('Vendor_request_model');`
2. Line 21: Remove `$this->load->model('Review_model');`
3. Lines 52-55: Remove entire vendor_request_stats block:
   ```php
   // Get vendor request stats
   $request_stats = $this->Vendor_request_model->get_customer_stats($user_id);
   // Get recent vendor requests
   $recent_requests = $this->Vendor_request_model->get_by_customer($user_id);
   $recent_requests = array_slice($recent_requests, 0, 5);
   ```
4. Lines 57-58: Remove:
   ```php
   $recent_reviews = $this->Review_model->get_by_customer($user_id);
   $recent_reviews = array_slice($recent_reviews, 0, 3);
   ```
5. Lines 71-72: Remove from data array:
   ```php
   'request_stats' => $request_stats,
   'recent_requests' => $recent_requests,
   'recent_reviews' => $recent_reviews
   ```

#### MODIFY:
1. Update dashboard index view to only show:
   - Event statistics
   - Checklist progress
   - Budget summary

---

### 3. application/controllers/Budget.php

#### DELETE/REMOVE:
1. Line 82-84: Remove from detail() method:
   ```php
   // Load Vendor_request_model to get approved requests
   $this->load->model('Vendor_request_model');
   $approved_requests = $this->Vendor_request_model->get_approved_by_event($event_id);
   ```

2. Line 91: Remove from data array:
   ```php
   'approved_requests' => $approved_requests
   ```

3. Line 315-330: Delete entire `auto_generate_from_requests()` method
   ```php
   public function auto_generate_from_requests($event_id) {
       ... entire method ...
   }
   ```

4. Line 316-317: Remove from update_item():
   ```php
   // Load Vendor_request_model
   $this->load->model('Vendor_request_model');
   ```

#### MODIFY:
1. In detail() method: Remove vendor_request references from budget detail view
2. Clarify budget is for manual cost tracking, not automatic from vendor requests

---

### 4. application/controllers/Review.php

#### ENTIRE FILE:
Add at the top after `<?php`:
```php
/**
 * Review Controller
 * DEPRECATED - Non-Payment Revision
 * 
 * Review system removed in non-payment platform revision.
 * Vendor work is not tracked by system anymore.
 */
```

#### MODIFY ALL methods:
Change all methods to redirect with message:
```php
public function [method_name]() {
    $this->session->set_flashdata('info', 'Fitur review telah dihapus dalam revisi sistem. Sistem Eventique adalah platform perencanaan event, bukan platform pemesanan jasa.');
    redirect('dashboard');
}
```

This keeps the file for backward compatibility but disables its functionality.

---

### 5. application/controllers/Vendor_request.php

#### ENTIRE FILE:
Add at the top after `<?php`:
```php
/**
 * Vendor Request Controller
 * DEPRECATED - Non-Payment Revision
 * 
 * Vendor request/booking system removed in non-payment platform revision.
 * This file is kept for backward compatibility but all functionality is disabled.
 */
```

#### MODIFY ALL public methods:
Change to redirect with message:
```php
public function [method_name]() {
    $this->session->set_flashdata('info', 'Fitur pemesanan vendor telah dihapus. Sistem ini hanya untuk perencanaan event. Kelola vendor terencana Anda di menu Event.');
    redirect('dashboard');
}
```

---

### 6. application/views/vendor_dashboard/index.php

#### REMOVE SECTIONS:
1. "Incoming Requests" section - remove entire card
2. "Recent Reviews" section - remove entire card
3. Any links to vendor_request pages
4. Any review statistics

---

### 7. application/views/vendor_dashboard/profile.php

#### REMOVE SECTIONS:
1. "Request Summary" statistics block
2. "Review Statistics" block
3. Links to vendor_request/vendor_requests
4. Links to review/vendor_reviews

---

### 8. application/views/customer_dashboard/index.php

#### REMOVE SECTIONS:
1. "Request Statistics" card
2. "Recent Requests" list
3. Any vendor request references

---

### 9. application/views/vendor/ folder

#### DELETE FILES:
- my_events.php
- upload_deliverable.php
- deliverables.php
- orders.php

#### KEEP FILES:
- index.php (vendor search)
- apply.php (vendor application)
- pending.php (admin approval)
- profile.php (vendor profile management)
- create.php (admin create vendor)

---

### 10. application/views/budget/ folder

#### MODIFY:
1. detail.php
   - Remove "Approved Requests" section if it exists
   - Remove auto-generate button
   - Keep only manual budget item management

2. index.php
   - No changes needed

---

### 11. application/models/Vendor_model.php

#### METHODS TO REMOVE:
1. `get_events($vendor_id)` - Vendor tidak lagi mengelola events
2. Any method related to request handling

#### METHODS TO KEEP:
- All profile/profile-related methods
- Verification methods
- get_verified(), get_all(), get_by_id(), etc.

---

### 12. application/models/Budget_model.php

#### METHODS TO REMOVE:
1. `get_by_vendor_request()` - Remove vendor_request references
2. Any method that references vendor_request_model

#### KEEP:
- All standard CRUD methods
- Event-based queries

---

### 13. application/models/Event_vendor_model.php

#### RENAME consideration: Consider renaming to Event_planned_vendor_model
But for now KEEP as is since table is still event_vendor

#### REMOVE METHODS:
- Any methods related to request/delivery workflow

#### KEEP:
- add_vendor()
- remove()
- get_by_event()
- vendor_exists_in_event()
- get_vendor_event()

---

### 14. configuration/routes.php

#### MODIFY:
1. Keep routes for existing active features
2. Comment out routes for:
   - vendor_request/* (will redirect anyway)
   - review/* (will redirect anyway)
3. Update vendor routes to remove:
   - vendor/orders
   - vendor/my_events
   - vendor/deliverables
   - vendor/upload_deliverable

---

## Summary of Changes

### Files to DELETE:
- [AFTER database migration] views/vendor_request/*
- [AFTER database migration] views/review/*

### Files to DISABLE:
- controllers/Review.php (redirect all methods)
- controllers/Vendor_request.php (redirect all methods)

### Files to MODIFY:
- Vendor.php (remove delivery/order methods)
- Customer_dashboard.php (remove request/review stats)
- Budget.php (remove vendor_request integration)
- Vendor_model.php (remove event management methods)
- Budget_model.php (remove vendor_request references)
- All view files for dashboard (remove request/review sections)
- config/routes.php (remove request/review routes)

### Core Philosophy After Changes:
✓ Users plan events with vendors listed
✓ Budget is tracked manually
✓ No automatic requests or orders
✓ No payment processing
✓ Vendor info is for reference only
✓ System is planning tool, not transaction platform

