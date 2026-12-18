# Properties + listing requests for the ANB backend

## How it works
1. An owner fills in "List your property" on the website → `POST /api/property-submissions`
2. It's saved with status **pending** (not public) and appears in the admin under
   **Properties → Requests** (gold badge in the sidebar). Optional email alert to the admin.
3. Admin reviews it, edits details/photos, calls or WhatsApps the owner, then **Approve** or **Reject**.
4. Approved (published) properties are returned by `GET /api/properties` for the website.

Admins can also add properties directly from **Properties → + Add property**.

## Database
`properties` — title, slug, purpose (sale/rent), type, location, address, price (AED, yearly for rent),
bedrooms (0 = studio), bathrooms, area_sqft, description, permit_number, featured,
status (pending/published/draft/rejected), source (website/admin), published_at,
owner_name, owner_phone, owner_email, owner_notes, admin_notes, timestamps

`property_images` — property_id, path, sort_order (first = cover)

Owner contact fields and admin notes are **never** returned by the public API.

## API
### POST /api/property-submissions  (multipart/form-data, send `Accept: application/json`)
| field | rules |
|---|---|
| owner_name | required |
| owner_phone | phone or email required |
| owner_email | phone or email required |
| purpose | required: `offplan`, `sale` or `rent` |
| type | required: apartment, villa, townhouse, penthouse, land, office, retail, other |
| location | required, e.g. "Dubai Marina" |
| bedrooms | optional, 0 = studio |
| bathrooms, area_sqft, price | optional numbers |
| message | optional text, private (admin only) |
| description | optional text, becomes the public description |
| photos[] | optional, up to 10 images, 5 MB each |
| website | hidden spam trap — leave empty |

Success → `201 { "message": "...", "reference": "ANB-00012" }`
Errors → `422 { "message": "...", "errors": { "owner_phone": ["..."] } }`
Limited to 5 submissions per minute per visitor.

### GET /api/properties
Filters: `purpose`, `type`, `location`, `min_beds`, `min_price`, `max_price`, `featured=1`,
`sort=newest|price_asc|price_desc`, `page`, `per_page` (max 50). Featured first, then newest.

### GET /api/properties/{slug}
One published property with `address` and all `images`. `description` is included in both endpoints.

## Files
New: `app/Models/Property.php`, `app/Models/PropertyImage.php`, `app/Support/PropertyPhotos.php`,
`app/Http/Controllers/Admin/PropertyController.php`, `app/Http/Controllers/Api/PropertyController.php`,
`app/Http/Controllers/Api/PropertySubmissionController.php`, `app/Http/Resources/PropertyResource.php`,
`config/anb.php`, `database/migrations/2026_12_15_000000_create_properties_table.php`,
`resources/views/admin/properties/index.blade.php`, `resources/views/admin/properties/form.blade.php`

Changed: `routes/api.php`, `routes/web.php`, `app/Http/Controllers/DashboardController.php`,
`resources/views/layouts/admin.blade.php`, `resources/views/dashboard.blade.php`

## Off-plan projects (added 18 Dec)
Set **Purpose** to **Off-plan** (Property type is then the unit type) and fill in the
**Off-plan details** box (developer, handover, payment plan). Rows saved earlier with type
"offplan" are converted by the migration.
The price shows as "From AED ...". API fields: `developer`, `handover`, `payment_plan`.
Migration: `2026_12_18_000000_add_offplan_fields_to_properties.php`.
