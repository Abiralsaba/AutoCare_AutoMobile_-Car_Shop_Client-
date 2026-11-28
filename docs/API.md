# Auto Care HTTP API

The local API base is `http://127.0.0.1:8080/api/v1`. Responses are JSON. Browser writes use Laravel web sessions and CSRF protection. Use HTTPS and secure cookies outside local development.

## Read endpoints

| Method and path | Purpose |
| --- | --- |
| `GET /products`, `GET /search` | Shared catalogue search and pagination |
| `GET /search/suggestions?q=...` | Up to six name and URL pairs, from two characters |
| `GET /catalog/facets` | Brand and category counts with other filters held constant |
| `GET /categories`, `GET /brands` | Paginated taxonomy |
| `GET /vehicles/makes` | Vehicle make IDs, names and slugs |
| `GET /vehicles/models?make=5` | Models scoped to an existing make ID |
| `GET /vehicles/generations?model=10` | Generations scoped to an existing model ID |
| `GET /vehicles/variants?generation=13` | Variants scoped to an existing generation ID |
| `GET /cart` | Current session’s lines, total, count and signed quote key |

Catalogue filters are `q`, `make` and `model` slugs, `generation` and `variant` IDs, `year`, `brand`, `category`, `condition`, `authenticity`, `min`, `max`, `stock`, `sort`, `page` and `per_page`. Multi-select values accept an array or comma-separated string, with up to 15 selections for brands and categories. Price filters are BDT values with zero to two decimal places. Stock is `in` or `out`. Sorts are `relevance`, `newest`, `price_asc`, `price_desc`, `name` and `best_selling` once delivered orders exist. The page size defaults to 24 and is capped at 48.

```sh
curl 'http://127.0.0.1:8080/api/v1/products?category=brakes&stock=in&sort=price_asc'
```

```json
{"current_page":1,"data":[],"per_page":24,"last_page":1,"total":0}
```

A selected model must belong to its make, a generation to its model, and a variant to its generation. Verified matching fitment or documented universal fit qualifies for the filtered catalogue. Product detail checks report compatible, incompatible or unknown for a specific variant.

## Writes and retries

Fetch `GET /forms/booking`, `GET /forms/quote` or `GET /forms/checkout` first, preserving the response session cookie. The endpoint returns `data.form_key` and `data.csrf_token`. Include the CSRF token in the `X-CSRF-TOKEN` header and the signed form key in the body. Reusing a successful form key in the same session returns the existing record.

| Method and path | Body |
| --- | --- |
| `POST /workshop/bookings` | `form_key`, `name`, `phone`, `vehicle`, `workshop_service_id`, `preferred_date` in YYYY-MM-DD. Optional `email`, `vehicle_year`, `preferred_time` in HH:mm, `notes`, and boolean `consent`. |
| `POST /workshop/quotations` | `form_key`, `name`, `phone`, `vehicle` and `notes`. Optional details and up to three `photos[]` JPEG, PNG or WebP files, up to 4 MB each. Send photos as multipart form data. |
| `POST /cart/{product}` | `quantity` from 1 to 99. Adds to the current quantity. |
| `PATCH /cart/{product}` | `quantity` from 1 to 99. Replaces the quantity. |
| `DELETE /cart/{product}` | Remove the selected cart line. |
| `POST /checkout` | `form_key`, `quote_key` from the cart, `name`, `phone`, optional `email`, and `address` or the signed-in customer’s `saved_address` ID. Product prices and quantities are calculated on the server. |

Phones accept Bangladeshi mobile format and common `+880` presentation. An accepted booking returns HTTP 201 and a reference such as `AC-B-...` with pending status. A repeated successful submission returns HTTP 200 and the same reference. Validation returns 422 with `message` and field-keyed `errors`. Other expected responses are 403 for disallowed access, 404 for missing resources, 419 for invalid session or CSRF, and 429 after exceeding rate limits.
