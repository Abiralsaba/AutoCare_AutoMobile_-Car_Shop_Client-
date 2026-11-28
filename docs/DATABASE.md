# Database

MariaDB `auto_care_db` is the local application database. The test database is `auto_care_test_db`. Their accounts are limited to their own databases. Both use InnoDB and `utf8mb4_unicode_ci`. Laravel migrations are authoritative. The seeded application starts with four workshop services and eleven category names, and zero products, brands, vehicle makes, fitment records, and orders.

## Tables and keys

| Domain | Tables and columns used |
| --- | --- |
| Catalogue | `products` holds `brand_id`, unique `sku` and `slug`, integer `price_minor`, `stock`, condition, authenticity, universal fit flag, offer flag, and `published_at`. `brands` and `categories` have unique slugs, and a category may reference its parent. `product_categories` uses the product/category pair as its primary key. |
| Product details | `product_images` stores media paths, position and alt text. `product_part_numbers` stores OEM or manufacturer numbers, with uniqueness on product, number and type. The generated `normalized_number` removes common punctuation and has a lookup index. `product_attributes` stores unique specification names. `product_attribute_values` stores a unique product/attribute pair and a value. |
| Fitment | `vehicle_makes`, `vehicle_models`, `vehicle_generations`, and `vehicle_variants` form the hierarchy. Model slugs are unique within the make. Generations store start/end years and variants can carry engine/chassis codes. `product_fitments` uses a unique product/variant pair, an explicit compatibility status, and the verification source. |
| Customer | `users` contains authentication fields, role and optional phone. `addresses` and `customer_vehicles` reference their owners. A saved vehicle may point to a verified variant. `password_reset_tokens` and `sessions` support Laravel auth. |
| Shopping | `carts` has a unique customer ID or hashed guest session key. `cart_items` uses a unique cart/product pair and quantity. `wishlists` has one list per customer. `wishlist_items` uses the list/product pair as its primary key. |
| Orders and payments | `orders` has a unique reference and checkout key, customer contact and delivery snapshot, exact totals, currency and status. `order_items` keeps product name, SKU, quantity and unit price. `order_status_histories` stores state changes and staff IDs. `inventory_movements` stores stock deltas and optional order links. `payments` keeps amount, method, status and future gateway reference separately from orders. |
| Workshop | `workshop_services` uses a unique slug and active flag. `service_bookings` holds a unique reference and request key, preferred Dhaka date and time, contact/vehicle details and status. `booking_status_histories` stores staff changes. `quotation_requests` holds a unique reference and request key, scope, details and status. `quotation_attachments` stores private paths and MIME metadata. `workshop_projects` and `project_images` support publication and before/after stages. |
| Business administration | `site_settings` stores a unique setting key and string value. `contact_messages` holds enquiries. `audit_logs` records staff and entity IDs, action, affected fields and timestamp. Laravel cache and queue tables also ship in the migrations. |

All business entities have an integer primary key except pair tables identified above. Eloquent catalogue admin models support Filament, while shared query-builder services enforce publication, eligibility and stock constraints at their write boundaries.

## Relationships

```mermaid
erDiagram
    BRANDS |o--o{ PRODUCTS : manufactures
    CATEGORIES |o--o{ CATEGORIES : contains
    PRODUCTS ||--o{ PRODUCT_CATEGORIES : classified_as
    CATEGORIES ||--o{ PRODUCT_CATEGORIES : contains
    PRODUCTS ||--o{ PRODUCT_PART_NUMBERS : has
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    PRODUCTS ||--o{ PRODUCT_ATTRIBUTE_VALUES : describes
    PRODUCT_ATTRIBUTES ||--o{ PRODUCT_ATTRIBUTE_VALUES : names
    VEHICLE_MAKES ||--o{ VEHICLE_MODELS : has
    VEHICLE_MODELS ||--o{ VEHICLE_GENERATIONS : has
    VEHICLE_GENERATIONS ||--o{ VEHICLE_VARIANTS : has
    VEHICLE_VARIANTS ||--o{ PRODUCT_FITMENTS : verifies
    PRODUCTS ||--o{ PRODUCT_FITMENTS : fits
    USERS |o--o| CARTS : owns
    USERS ||--o{ CUSTOMER_VEHICLES : saves
    USERS ||--o{ ADDRESSES : saves
    CARTS ||--o{ CART_ITEMS : contains
    PRODUCTS ||--o{ CART_ITEMS : selects
    USERS |o--o{ ORDERS : places
    ORDERS ||--|{ ORDER_ITEMS : snapshots
    ORDERS ||--o{ ORDER_STATUS_HISTORIES : records
    ORDERS ||--o{ PAYMENTS : records
    ORDERS |o--o{ INVENTORY_MOVEMENTS : causes
    WORKSHOP_SERVICES ||--o{ SERVICE_BOOKINGS : receives
    SERVICE_BOOKINGS ||--o{ BOOKING_STATUS_HISTORIES : records
    QUOTATION_REQUESTS ||--o{ QUOTATION_ATTACHMENTS : holds
    WORKSHOP_PROJECTS ||--o{ PROJECT_IMAGES : illustrates
```

## Query and transaction decisions

Publication and price, brand and publication, vehicle model/year range, vehicle variant/fitment status, and order status have secondary indexes. Foreign keys protect referenced records. Order items retain their snapshots if a product reference is ever removed. The insertion and cancellation paths update orders, inventory and histories in transactions. A unique checkout key plus locks on the cart and stock rows controls retry and concurrency. Search uses bounded, parameterized matching and exact normalized part-number lookups. Verify text search and facet query cost against the actual catalogue before deciding on full-text search or a category ancestry cache.
