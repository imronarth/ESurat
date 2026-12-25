# ESurat Refactor — Design

Date: 2026-12-25 (revision 2, after builder check)
Status: for approval
Branch: `imron/refactor-plan`

## 1. Intent and why

ESurat is a document numbering app. It works, but the code is hard to change:

- The same logic is copied 24 times (8 document types × 3 divisions).
- The same validation rules are copied 155 times.
- The same HTML form is copied about 150 times.
- The Backup and Hapus Data pages are walls of buttons.

The owner wants a plan to refactor with CodeIgniter 4 best practices, a
Laravel-style form layer, and a cleaner Backup / Hapus Data menu.

Goal of the work: make a small change in one place, not in 24 places, without
breaking the running app.

## 2. What exists today (measured)

| Area | Fact |
|---|---|
| Framework | CodeIgniter 4.1.4, PHP 7.4, MariaDB 10.6, Apache in Podman |
| Document controllers | 24 files, 1,258–1,781 lines each |
| Total controller lines | ~43,700 (`Excel.php` alone = 6,903) |
| Views | 196 files, 20,279 lines |
| Validation | 155 inline `$this->validate([...])` calls; `Config\Validation` has no rule groups |
| Validation output in views | 582 `$validation->getError()` / `hasError()` calls |
| Validation errors shown today | **never** — no controller stores errors in session (`with('errors'` → 0 hits) |
| Raw SQL | 192 `$this->db->query(...)` calls; 503 `$this->db->table(...)` calls |
| Tests | none (only CI starter examples); `phpunit` is not in the app image (`--no-dev`) |
| Routing | `setAutoRoute(true)`; many POST actions only work through auto-routing |
| CSRF | globally OFF (`Config\Filters::$globals['before']` has `// 'csrf'`), but every form already prints `csrf_field()` |
| Destructive actions | `POST /clear/all` truncates 8 tables; no server-side confirm |
| Data in this environment | `berita_acara` has 1 row, other tables 0; history tables empty; `public/doc` has 24 files |

### 2.1 The data model (must not change)

Three divisions:

| Division key | Division id | URL suffix | File folder |
|---|---|---|---|
| smit | 1 | `_smit` | `doc/smit` |
| itprgs | 2 | `_itprgs` | `doc/itprgs` |
| itbusol | 3 | `_itbusol` | `doc/itbusol` |

Eight types. Columns are **not** shared everywhere:

| Type | Table | Division column | Key columns |
|---|---|---|---|
| BA | `berita_acara` | `PihakPertama` | PK `No_Surat`, `pihakkedua`, `perihal`, `pic` |
| NR | `notulen_rapat` | `Menyetujui` | PK `No_Surat`, `setuju_nama`, `ditujukan`, `perihal` |
| SP3 | `sp3` | `dari` | PK `no_sp3`, `ditujukan_nama`, `dari_nama`, `perihal` |
| SPK | `spk` | `id_menyetujui` | PK `No_Surat`, `Menyetujui`, `Ditujukan`, `Perihal`, `Nominal`, `currency` |
| WO | `work_order` | `PihakPertama` | same columns as BA (`LIKE berita_acara`) |
| PC | `project_charter` | `PihakPertama` | same as BA |
| PKS | `pks` | `PihakPertama` | same as BA |
| FPSTI | `fpsti` | `PihakPertama` | same as BA |

Every table has an `id INT UNSIGNED AUTO_INCREMENT UNIQUE`. `id` is **not** the
identity; `No_Surat` / `no_sp3` is the primary key. So resetting the
auto-increment value does not matter.

### 2.2 URL surface per document prefix

Desired surface (the same for all 24 prefixes). Today most of it exists, but
not all of it — see the note below.

| Method | URL | Action |
|---|---|---|
| GET | `/{p}` | list page |
| GET | `/{p}/ajaxDataTables` | DataTables JSON |
| GET | `/{p}/create` | create form |
| POST | `/{p}/save` | store |
| GET | `/{p}/createbd` | back-date form |
| POST | `/{p}/savebd` | store back-date |
| GET | `/{p}/multiple` | Excel import form |
| POST | `/{p}/save_multiple` | import Excel |
| GET | `/{p}/template_excel` | download template |
| GET | `/{p}/viewExcel` | Excel export page |
| POST | `/{p}/excel` | download Excel |
| GET | `/{p}/edit/{a}/{b}/{c}` | edit form |
| POST | `/{p}/update/{a}/{b}/{c}` | update |
| GET | `/{p}/delete/{a}/{b}/{c}` | confirm "cancel number" page (no action) |
| POST | `/{p}/delete/{a}/{b}/{c}` | cancel number (soft) |
| GET | `/{p}/deldoc/{a}/{b}/{c}` | confirm "delete file" page (no action) |
| POST | `/{p}/deldoc/{a}/{b}/{c}` | delete attached file |
| GET | `/{p}/{a}/{b}/{c}` | detail |

`{a}/{b}/{c}` are the three `/`-separated parts of `No_Surat`. The old code
also redirects `/{p}/edit` and `/{p}/delete` (no parts) back to the list.

**Not uniform today:** `template_excel` exists only in the 8 `_smit`
controllers (`Ba_smit`, `Nr_smit`, `Sp_smit`, `Spk_smit`, `Wo_smit`, `Pc_smit`,
`Pks_smit`, `Fpsti_smit`). All `v_create_multiple_*` views link to the `_smit`
variant, so the template is really per **type**. The new registry exposes it on
all 24 prefixes. That is a fix, not a new feature: the same template file, one
more URL shape.

## 3. Goals, non-goals, anti-goals

### Goals

1. One implementation for the document module (list, create, import, edit,
   back-date, detail, cancel, file delete, Excel export/template).
2. Validation defined once per form, FormRequest style, with messages in one
   place. Views use small field helpers for label, input and error.
3. Backup and Hapus Data each become one page with dropdowns and one button,
   plus one sidebar menu.
4. Security basics: CSRF on, auto-routing off, destructive actions on POST
   only, every page really login-protected, admin pages really admin-only.
5. A safety net of tests that lets each step ship alone.
6. Old URLs, file folders, filenames and document number format stay the same.

### Non-goals

- No UI redesign (stay on AdminLTE 2 / Bootstrap 3).
- No database schema change.
- No new features. A per-type Excel export would be a new feature, so it is
  not added.
- No PHP 8 / CI 4.6 upgrade inside this refactor (separate design later).
- No change of document number format or Excel column layout.

### Anti-goals (the refactor failed if)

- Users must learn new URLs or re-bookmark pages.
- A back-dated number is wrong, or a number is duplicated.
- A ZIP download or Excel file has a new name or new layout.
- Data is deleted because a page was refreshed.

## 4. Constraints

- PHP 7.4 only until the upgrade step. No PHP 8 syntax (`match`, enums,
  constructor promotion, typed properties are allowed but not needed).
- Keep table and column names exactly (`No_Surat`, `no_sp3`, `PihakPertama`,
  `Menyetujui`, `Menyetujui`, `dari`, `id_menyetujui`, `pihakkedua`,
  `PihakKedua`, `ditujukan`, `setuju_nama`, `lampiran`, `Lampiran`, `pic`,
  `dokumen`, `keterangan`, `pihak_nama`, `dari_nama`, `ditujukan_nama`).
  Casing differs per table; the registry stores the exact names.
- Keep file paths: `public/doc/{division}/{type}/`, served as `doc/...`
  (web root is `public/`).
- Keep ZIP names, e.g. `Dokumen BA Sr. Manager IT-{dMyyyy}-{Hms}.zip`,
  `Dokumen Semua Manager-{dMyyyy}-{Hms}.zip` for the all-division backup.
- Keep Excel names, e.g. `Data All BA Senior Manager IT.xlsx`.
- No database data change without explicit approval (project rule).
- Work happens on personal branches (`imron/*`), never on `main`.
- Existing files keep their formatting. No mass reformat. Formatters run only
  on new or fully rewritten files.

## 5. Approaches considered (decided with the owner)

**A. Full rewrite.** New app structure, all modules at once. Cleanest end
state, but a long freeze and every bug arrives together. With no tests, high
risk. Rejected.

**B. Step-by-step refactor, same URLs (chosen).** One shared document core.
Every old URL keeps working. One document type per pull request. Safety net
first.

**C. Quick wins only.** Validation classes, menu, bug fixes, CSRF. Low risk,
but the 43k lines stay. Rejected as the whole plan; kept as the first steps
inside B.

Form layer (decided): **FormRequest-style class + field helpers**.

## 6. Target design

### 6.1 Module map

```
app/
  Config/Documents.php        # registry: divisions, types, URL prefixes, columns
  Libraries/
    DocumentNumber.php        # number generation + back-date renumber
    DocumentFiles.php         # PDF upload/move/delete, safe paths
    ArchiveBackup.php         # ZIP per folder/scope (replaces Dokumen::*)
    ExcelExport.php           # one workbook per division (all 8 types)
    ExcelImport.php           # per-type template + import rows
    FormErrors.php            # read errors from session for views
  Models/DocumentModel.php    # one model for all 8 tables
  Controllers/Documents.php   # one controller for all 24 prefixes
  Controllers/Backup.php      # Backup pages + ZIP / Excel download
  Controllers/Clear.php       # page + delete action
  Validation/DocumentRequest.php
  Validation/AuthRequest.php
  Validation/UserRequest.php
  Validation/SettingRequest.php
  Helpers/field_helper.php    # field_label/input/select/file/error
  Views/documents/index.php   # shared list page
  Views/documents/form.php    # shared create/edit page
  Views/documents/detail.php
  Views/documents/confirm.php # confirm cancel / delete file
  Views/documents/fields/*.php
```

Old controllers (`Ba_smit`, `Nr_itprgs`, ...) are deleted only when their
routes point to `Documents` and their tests pass.

### 6.2 Routing (explicit, no auto-routing)

`app/Config/Documents.php` holds a map of old prefix → type + division:

```php
public $prefixes = [
    'ba_smit'   => ['type' => 'ba', 'division' => 'smit'],
    'ba_itprgs' => ['type' => 'ba', 'division' => 'itprgs'],
    // ... 24 entries, copied from the current Routes.php
];
```

`Routes.php` keeps every old URL with a loop:

```php
foreach (config('Documents')->prefixes as $p => $d) {
    $t = $d['type']; $v = $d['division'];
    $routes->get($p, "Documents::index/{$t}/{$v}");
    $routes->get("{$p}/ajaxDataTables", "Documents::ajaxDataTables/{$t}/{$v}");
    $routes->get("{$p}/create", "Documents::create/{$t}/{$v}");
    $routes->post("{$p}/save", "Documents::save/{$t}/{$v}");
    $routes->get("{$p}/createbd", "Documents::createbd/{$t}/{$v}");
    $routes->post("{$p}/savebd", "Documents::savebd/{$t}/{$v}");
    $routes->get("{$p}/multiple", "Documents::multiple/{$t}/{$v}");
    $routes->post("{$p}/save_multiple", "Documents::saveMultiple/{$t}/{$v}");
    $routes->get("{$p}/template_excel", "Documents::templateExcel/{$t}/{$v}");
    $routes->get("{$p}/viewExcel", "Documents::viewExcel/{$t}/{$v}");
    $routes->post("{$p}/excel", "Documents::excel/{$t}/{$v}");

    $seg = '(:segment)/(:segment)/(:segment)';
    $routes->get("{$p}/edit/{$seg}", "Documents::edit/{$t}/{$v}/$1/$2/$3");
    $routes->post("{$p}/update/{$seg}", "Documents::update/{$t}/{$v}/$1/$2/$3");

    // destructive: GET shows a confirm page, POST acts. Same URL, same method path.
    $routes->get("{$p}/delete/{$seg}", "Documents::confirmCancel/{$t}/{$v}/$1/$2/$3");
    $routes->post("{$p}/delete/{$seg}", "Documents::cancel/{$t}/{$v}/$1/$2/$3");
    $routes->get("{$p}/deldoc/{$seg}", "Documents::confirmDeleteFile/{$t}/{$v}/$1/$2/$3");
    $routes->post("{$p}/deldoc/{$seg}", "Documents::deleteFile/{$t}/{$v}/$1/$2/$3");

    $routes->get("{$p}/edit", fn () => redirect()->to("/{$p}"));
    $routes->get("{$p}/delete", fn () => redirect()->to("/{$p}"));
    $routes->get("{$p}/{$seg}", "Documents::detail/{$t}/{$v}/$1/$2/$3");
}
```

No new URLs. The method changes from GET to POST; the path stays the same, so
old bookmarks show the confirm page instead of doing damage.

Non-document routes stay explicit: `/`, `/login`, `POST /login`, `/logout`,
`/home`, `/user`, `/profil`, `/kodesurat`, `/baganorg`, `/jenissurat`,
`/dokumen`, `/excel`, `/clear`, and their POST actions.

### 6.3 Documents core

`Documents` controller methods are generic. Each method loads the type and
division first, then calls shared services:

```php
public function index(string $type, string $division)
{
    $doc = config('Documents')->make($type, $division);
    return view('documents/index', [
        'doc'      => $doc,
        'years'    => $this->documentModel->years($doc),
        'min_date' => $this->documentModel->lastDate($doc),
    ]);
}
```

`DocumentModel` (extends `CodeIgniter\Model`) holds one table name, set per
request from the registry. It owns: `years()`, `lastDate()`, `firstDate()`,
`findByNumber()`, `page()` (DataTables source), `insertDocument()`,
`cancelNumber()`, `clearFile()`.

DataTables output moves from the per-controller `DataTables::of($builder)` into
`DocumentModel::page()`. Columns come from the registry, so `NR`, `SP3` and
`SPK` can override the set. The strike-through rule for
`keterangan = 'Nomor Batal Digunakan'` becomes one formatter for all types.

### 6.4 Validation, FormRequest style

One class per form:

```php
namespace App\Validation;

class DocumentRequest
{
    public static function create(): array
    {
        return [
            'rules' => [
                'tanggal'    => 'required|valid_date',
                'pihakkedua' => 'required|max_length[50]',
                'perihal'    => 'required|max_length[300]',
                'pic'        => 'required|max_length[50]',
                'dokumen'    => 'ext_in[dokumen,pdf]|max_size[dokumen,6144]|mime_in[dokumen,application/pdf]',
            ],
            'errors' => [
                'tanggal'    => ['required' => 'Tanggal Harus Diisi'],
                'pihakkedua' => ['required' => 'Pihak Kedua Harus Diisi'],
                'perihal'    => ['required' => 'Perihal Harus Diisi'],
                'pic'        => ['required' => 'PIC Harus Diisi'],
                'dokumen'    => [
                    'ext_in'   => 'Format file harus .pdf',
                    'mime_in'  => 'Format file harus .pdf',
                    'max_size' => 'File tidak boleh diatas 6MB',
                ],
            ],
            'fields' => ['tanggal', 'pihakkedua', 'perihal', 'pic', 'dokumen'],
        ];
    }
}
```

`BaseController` gets one helper:

```php
protected function validateRequest(array $request): bool
{
    $validation = \Config\Services::validation();
    $validation->setRules($request['rules'], $request['errors']);

    if (! $validation->withRequest($this->request)->run()) {
        session()->setFlashdata('errors', $validation->getErrors());
        return false;
    }
    return true;
}
```

Caller:

```php
if (! $this->validateRequest(DocumentRequest::create())) {
    return redirect()->to("/{$prefix}/create")->withInput();
}
```

**Important behaviour note.** Today no controller stores validation errors, so
`$validation->getError()` in the views always prints empty. After this change
the messages appear for the first time. That is intended: silent validation is
a bug, and the whole point of the form layer. The doc's earlier claim that old
views already read the session was wrong.

To show errors through the old `$validation->getError()` calls during the
migration, pilots pass a small reader instead of the service:

```php
// App\Libraries\FormErrors
public function hasError(string $field): bool
public function getError(string $field): string
public function getErrors(): array
```

```php
'validation' => new \App\Libraries\FormErrors(),   // reads session('errors')
```

New views use `field_error()`, which reads the same session key.

Shared rule groups go in `app/Config/Validation.php`:

```php
public $pdf   = ['label' => 'Dokumen', 'rules' => 'ext_in[dokumen,pdf]|max_size[dokumen,6144]|mime_in[dokumen,application/pdf]'];
public $excel = ['label' => 'File Excel', 'rules' => 'ext_in[lampiran,xls,xlsx]|max_size[lampiran,10240]'];
public $date  = ['label' => 'Tanggal', 'rules' => 'required|valid_date'];
```

### 6.5 Field helpers (Laravel-like form feel)

`app/Helpers/field_helper.php`, loaded in `BaseController::$helpers`:

```php
field_open($action, ['files' => true])          // form + CSRF token
field_label('perihal', 'Perihal', true)         // true = required star
field_text('perihal', ['maxlength' => 300])     // old() + has-error + error text
field_date('tanggal', ['min' => $min])
field_file('dokumen', ['accept' => 'application/pdf'])
field_select('tahun', $options, $selected)
field_error('perihal')                          // reads session errors
field_submit('Simpan', 'fa-save')
```

Helpers return the same HTML the views produce today (Bootstrap 3
`form-group`, `has-error`, `help-block`), so the look does not change.

Before / after (create Berita Acara):

```php
// today: ~10 lines per field, plus the error block in 582 places
<div class="form-group <?= ($validation->hasError('perihal')) ? 'has-error' : ''; ?>">
  <label for="perihal" class="col-sm-2 col-form-label">Perihal<span style="color: red;">*</span></label>
  <div class="col-sm-10">
    <input maxlength="300" type="text" class="form-control" id="perihal" name="perihal" value="<?= old('perihal'); ?>">
    <div class="invalid-feedback help-block"><?= $validation->getError('perihal'); ?></div>
  </div>
</div>

// after
<?= field_text('perihal', ['label' => 'Perihal', 'maxlength' => 300, 'required' => true]) ?>
```

### 6.6 Backup and Hapus Data (dropdown UI)

Today: 28 forms on each page (24 type+division, 3 division-level, 1 all), four
columns of buttons; confirm dialogs on only some buttons; one wrong action
(`spitbusol` used twice); header text "File Download ZIP" on the delete page.
Excel export is per **division** only (all 8 types in one workbook); there is
no per-type Excel path anywhere.

Sidebar: one treeview **"Backup & Hapus Data"** with three children:

```
Backup & Hapus Data
  ├── Backup Dokumen (ZIP)   -> /dokumen
  ├── Backup Data (Excel)    -> /excel
  └── Hapus Data             -> /clear
```

**Backup Dokumen (ZIP)** — one form:

```
Divisi : [ Senior Manager IT ▾ ]     (option: Semua divisi)
Jenis  : [ Berita Acara ▾ ]          (option: Semua jenis)
[ Download ZIP ]
```

**Backup Data (Excel)** — one form, division only:

```
Divisi : [ Senior Manager IT ▾ ]     (option: Semua Manager)
[ Download Excel ]
```

No "Jenis" dropdown here, because the workbook already holds all 8 types and a
per-type workbook would be a new feature.

**Hapus Data** — one form:

```
Divisi : [ Senior Manager IT ▾ ]     (option: Semua divisi)
Jenis  : [ Berita Acara ▾ ]          (option: Semua jenis)
Data   : 1.234 surat, 987 file       (count shown after choose)
[ Hapus Data ]  -> SweetAlert2: "Hapus 1.234 data Berita Acara SMIT?"
```

Rules and endpoints:

- `POST /dokumen/download` with `division` (`smit|itprgs|itbusol|all`) and
  `type` (`ba|nr|...|all`). Keeps the old ZIP names for the matching scope.
- `POST /excel/download` with `division` (`smit|itprgs|itbusol|all`).
- `POST /clear/delete` with `division` and `type` (both accept `all`).
- `POST` only. No destructive action on GET.
- CSRF token required (after CSRF is on).
- `isLoggedIn` + `UserFilter` (Admin) on all three pages.
- The 28 old POST endpoints stay as thin aliases for one release, then are
  removed.
- Delete runs in one transaction: DB rows first, then files, then a flash
  message with counts.
- **No `TRUNCATE`.** `TRUNCATE` does an implicit commit, so it cannot sit in a
  transaction. Use `DELETE` inside the transaction. `id` is not the identity
  (PK is `No_Surat`), so not resetting auto-increment changes nothing users
  can see.
- Log every delete (`log_message('warning', ...)` with user id, division, type,
  counts).

### 6.7 Document number generation (hardest part)

`App\Libraries\DocumentNumber` owns the logic now copied everywhere:

- `next($doc, string $tanggal): string` — builds
  `{kode_surat}-{nnn}/{kode_bagan}/{tahun}-{kode_jenis}`, with the existing
  rules for when the counter resets to `001`.
- `storeBackdate($doc, array $input)` — the current `savebd` flow: renumber
  rows after the chosen date, then insert.
- `duplicateCheck(string $noSurat)` — the current `find($no_ba)` guard.
- `queueGuard()` — the current "Database Mengalami Antrian" /
  "Auto Number Bentrok" checks.

The current renumbering uses `str_shuffle()` as a temporary unique value. It is
replaced by a transactional two-step update with a prefix that cannot collide
(`~TMP-{id}`), then the final number. Same visible result, and no random value
left in the table if a request dies halfway.

This library is built test-first. Its ground truth is either a production
snapshot (preferred) or generated fixtures (fallback) — see 8.1.

### 6.8 Security and correctness fixes

| Fix | Where | Note |
|---|---|---|
| Three prefixes not login-protected (`pc_itbusol`, `pks_itbusol`, `fpsti_itbusol`) | `app/Config/Filters.php:106-119` | typos `pc_itsmit`, `pks_itsmit`, `fpsti_itsmit` in the **isLoggedIn** list. Live hole: list, create, edit, cancel, deldoc work without login |
| Duplicate `spitbusol` action for SPK Busol | `app/Views/backup/v_index_delete.php:132` | should be `spkitbusol` |
| Header text "File Download ZIP" on delete page | `app/Views/backup/v_index_delete.php` (4 boxes) | copy-paste bug |
| CSRF off globally | `app/Config/Filters.php` | turn on after explicit routes exist; all forms already send the token |
| Auto-routing on | `app/Config/Routes.php:26` | turn off after all URLs are explicit |
| Destructive GET links | document views (`delete`, `deldoc`) | convert to POST via confirm page |
| No session regeneration on login | `app/Controllers/Auth.php:42` | `session()->regenerate(true)` |
| `logout` leaves session data | `app/Controllers/Auth.php:55` | `session()->destroy()` |
| `userLogin()` runs a query on every call | `app/Helpers/custom_helper.php` | cache per request, return `null` when logged out |
| No transaction around `Clear::all` | `app/Controllers/Clear.php:484` | `transStart()/transComplete()` + `DELETE` |
| `glob()` then `unlink()` ignores failures | `app/Controllers/Clear.php` | `DocumentFiles::deleteFolder()` with error log |
| Hardcoded `id_surat=1`, `id_jns_srt=1`, `pihak1=N` in views | create views | move to the registry |

The three unprotected prefixes are a live login hole. They are fixed in a small
hotfix PR (P-1) before anything else, not in P3.

### 6.9 Permission matrix

What the code does today:

| Page / action | Login | Admin (`UserFilter`) |
|---|---|---|
| Document list, create, save, import, edit, update, cancel | yes | no (only hidden in the UI) |
| `viewExcel`, `deldoc` | yes | yes |
| `/user`, `/kodesurat`, `/baganorg`, `/jenissurat` | yes | yes |
| `/dokumen`, `/excel`, `/clear` | yes | yes |
| Home, profil | yes | no |

The plan keeps this matrix, with the typo fix. `User` keeps the daily document
work; `Admin` keeps settings, backup, export and delete-data. If the owner
wants `User` to lose write rights, the matrix changes and so do P3 and P6.

`UserFilter` stays action-level for `viewExcel` / `deldoc`, and becomes
prefix-level for the three admin-only sections (`/dokumen*`, `/excel*`,
`/clear*`), because those pages only have one action each now.

### 6.10 Views

- One `documents/index.php` with a DataTables config from the registry.
- One `documents/form.php` with a per-type field partial (SP3 has extra
  fields and keeps its own).
- One `documents/detail.php`, one `documents/import.php`,
  one `documents/export.php`, one `documents/confirm.php`.
- Delete about 150 of the 196 views as types migrate. Keep the AdminLTE shell
  (`layout/*`, `v_login`, `v_home`, errors).

## 7. Phases (each phase = one pull request on `imron/*`)

Every phase ends with: tests green, a manual check of the touched pages, and
no other page changed.

### P-1 — Hotfix: unprotected prefixes

- Fix the three typos in `isLoggedIn`.
- Test: those three prefixes redirect to `/login` when logged out.
- Done when: hotfix is live and the test exists.

### P0 — Safety net

- Test rig (needs owner approval, see 8.1): a `test` service that has
  `vendor/bin/phpunit`, and a `newsurat_test` database built from
  `docker/db/01-schema.sql` + `UsersSeeder`.
- Feature tests: login, logout, all 24 list pages return 200 with the right
  title, the 3 admin pages, 1 create form, 1 detail page, 1 Excel page.
- Unit tests: `userLogin()`, `FormErrors`.
- README: how to run tests inside the container.
- Done when: `phpunit` is green and covers 28 pages.

### P0.5 — Baseline capture (deferred until a production dump exists)

- Load the anonymized production dump into a scratch database.
- Capture: golden Excel files per division, golden ZIP file lists,
  number-generation cases (next number, reset by year, reset on kode change,
  back-date insert, back-date renumber, duplicate guard, cancelled rows).
- Store as fixtures. No code change.
- If no snapshot exists: generate fixtures from the code rules and mark them
  "invented, not observed" in the test suite.
- Owner answer (2026-12-26): no snapshot for now. The team starts P-1 → P4
  with invented fixtures; P0.5 runs later when a dump is available, and the
  generated cases are replaced by observed ones before P5.

### P1 — Validation + field helpers (pilot on BA SMIT)

- `BaseController::validateRequest()`, `FormErrors`,
  `app/Validation/{Document,Auth,User,Setting}Request.php`, `field_helper.php`.
- Use them in `Auth`, `User`, `Kodesurat`, `Baganorg`, `Jenissurat`, and in
  `Ba_smit` create/save/savebd/multiple + its views.
- Error messages become visible (intended).
- Done when: same messages and redirects as before (now visible), same `old()`
  values, 24 list pages still pass, login works.

### P2 — Backup / Hapus Data dropdown

- `Backup` controller pages + `POST /dokumen/download`,
  `POST /excel/download`, `POST /clear/delete`.
- New views with dropdowns; sidebar merged into one menu; counts in the confirm.
- Fix `spitbusol`, the header text, the filter typos (already done in P-1).
- Old endpoints stay as aliases.
- Done when: every old action is reachable (24 type+division, 3 division, 1
  all), counts match, SweetAlert confirm shows, admin-only works.

### P3 — Explicit routes, auto-routing off, CSRF on

- Write all routes (6.2) and point document prefixes at the existing
  controllers first (`Ba_smit::index`, ...).
- `setAutoRoute(false)`, `csrf` in globals `before`.
- Replace destructive GET links with confirm-then-POST.
- Done when: all P0 smoke tests pass with auto-routing off and CSRF on, and a
  click-through of every action works.

### P4 — Documents core, pilot type BA (3 divisions)

- `Config/Documents.php`, `DocumentModel`, `DocumentNumber`, `DocumentFiles`,
  `Documents` controller for `ba` only.
- Route `ba_smit`, `ba_itprgs`, `ba_itbusol` to `Documents`.
- Delete `Ba_smit`, `Ba_itprgs`, `Ba_itbusol` and their 21 views.
- Number tests from P0.5.
- Done when: BA acts exactly like before (list, create, back-date, import,
  edit, cancel, file delete, detail, Excel) and the 3 BA prefixes pass.

### P5 — Repeat P4 per type

Order: `nr`, `spk`, `wo`, `pc`, `pks`, `fpsti`, `sp3` (SP3 last, it has its
own columns and extra fields). Each PR: 1 type × 3 divisions, delete 3
controllers + ~21 views, add tests, keep Excel output identical.

### P6 — Shared views

- One index/form/detail/import/export set for all types.
- Delete the remaining duplicated views.
- Done when: view count drops from 196 to about 30 and every page renders the
  same.

### P7 — Dokumen + Excel services

- `ArchiveBackup` replaces the 30 ZIP methods in `Dokumen` (1,258 lines).
- `ExcelExport` / `ExcelImport` replace the 4 giant methods in `Excel`
  (6,903 lines). Same filenames, same columns, same number formats, same
  strike-through rule for cancelled numbers.
- Done when: ZIP and Excel output match the P0.5 fixtures (structure, headers,
  cell values — not binary bytes).

### P8 — Home dashboard

- Replace the ~60 per-table count queries in `Home::index` with 3 grouped
  queries (count + uploaded count per table).
- Done when: dashboard numbers match the old page.

### P9 — Cleanup

- Remove unused models (`BeritaAcaraModel` copies), dead helpers, old aliases,
  stale comment blocks in `v_nav.php`.
- Update README (architecture, tests, how to add a document type).
- Optional, separate: PHP 8 + CI 4.6 upgrade design.

## 8. Test strategy

### 8.1 Where tests run (approved 2026-12-26)

- The app image uses `composer install --no-dev`, so `phpunit` is not there.
- Add a Dockerfile stage (or build arg) `test` that installs dev dependencies,
  and a `test` service in `compose.yaml` that runs
  `vendor/bin/phpunit` against the `db` service with `CI_ENVIRONMENT=testing`.
- Create `newsurat_test` from `docker/db/01-schema.sql` (a new init file
  `docker/db/02-test-db.sql`). `app/Config/Database.php` gets a `tests` group
  pointing at it instead of SQLite `:memory:`, because feature tests use MySQL
  syntax (`SUBSTRING`, `SUBSTRING_INDEX`, `ESCAPE`).
- This changes `compose.yaml`, `Dockerfile`, `docker/db/` and creates a
  database. Approved by the owner on 2026-12-26.

### 8.2 Test layers

- Unit: `DocumentNumber` (all reset rules and back-date cases), `field_*`
  helpers (HTML shape), `DocumentFiles` (path safety), `FormErrors`.
- Feature: every list page, every create form, one save per type, one
  validation failure per form, login/logout, admin-only redirect, logged-out
  redirect for admin pages.
- Golden files: from P0.5 (production) or generated fixtures.
- Tests use `DatabaseTestTrait` with `refresh = true` and their own fixtures.

## 9. Risks and how we handle them

| Risk | Handling |
|---|---|
| No production data → numbering ground truth is invented | P0.5; mark fixtures as invented; add a "compare with production" checklist before P4 ships |
| Real schema differs from `docker/db/01-schema.sql` | P0.5 compares `SHOW CREATE TABLE` from production with the file before the registry is written |
| Number logic differs per type in small ways | P4 lists each difference before code moves; SP3 last |
| Turning off auto-routing breaks hidden POST URLs | P3 lists every URL used by views and JS; smoke tests cover them |
| CSRF breaks a POST without a token | Token scan in P3: every `<form` and every `$.post` / `ajax` |
| Old bookmarks with `delete` / `deldoc` GET | GET renders a confirm page, does not act; POST to the same URL acts |
| ZIP / Excel names or layout change | Names in the registry; golden-file tests in P7 |
| Delete by accident | POST + CSRF + admin filter + SweetAlert + counts in the confirm |
| Two branches touch the same views | One type per PR; shared docs in `docs/superpowers/specs/` |

## 10. Left to the builder

- Exact field list per type, read from the current views.
- Per-type differences in `DocumentNumber` (reset rules, back-date).
- DataTables column set per type (`NR`, `SP3`, `SPK` differ).
- Excel column layout per type (from `Excel.php`).
- Fixture content and counts.
- Column map details: `pic` prefill by `hak_akses`, `no_sp3` PK, casing.

## 11. Decisions and open items

From the owner:

- Approach B (step-by-step, same URLs).
- Form layer: FormRequest-style class + field helpers.

My calls (correct them if wrong):

- Stay on PHP 7.4 and CI 4.1.4 during the refactor; upgrade later.
- Keep the AdminLTE 2 look; no UI redesign.
- One "Backup & Hapus Data" parent menu.
- Delete actions become POST; old GET URLs show a confirm page on the same URL.
- Keep division-level and all-division scopes in the new Backup / Hapus pages,
  with the old filenames.
- Excel page has a division dropdown only; no per-type Excel.
- `DELETE` inside a transaction instead of `TRUNCATE`.
- `template_excel` works on all 24 prefixes.
- Keep the current permission matrix (User does document work; Admin does
  settings, backup, export, delete).
- Hotfix the three unprotected prefixes first (P-1).

Open items for the owner: none.

Answered by the owner (2026-12-26):

1. Production dump / `public/doc`: not available yet. Start without it; P0.5
   is deferred until a dump arrives.
2. Test rig: approved. `compose.yaml`, `Dockerfile` and `docker/db/` may
   change, and `newsurat_test` may be created.
3. Permission matrix: keep today's matrix. `User` keeps document write rights.
