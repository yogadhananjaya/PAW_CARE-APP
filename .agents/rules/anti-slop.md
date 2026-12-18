---
trigger: always_on
---

# Anti-Slop & Design Taste Rules (PAWCARE)

1. **Clean Laravel Architecture**:
   - Keep controllers thin; place domain logic in `app/Services/`.
   - Validate all user inputs via FormRequests or `$request->validate()`.
   - Use Eloquent models with explicit `$fillable`, `$casts`, and relationships.
   - No raw SQL string interpolation, no `echo "<script>alert(...)"` in controllers, no dead code or unused files.

2. **Anti-Slop Code Hygiene**:
   - Never create temporary dump files (`scratch/`, `all_program.txt`, `file.txt`).
   - Do not duplicate logic across controllers or views; extract Blade components/layouts and Service methods.
   - Remove unused imports, unused variables, and filler comments.

3. **Strict No-Gradient & Muted Color Policy**:
   - **FORBIDDEN**: `linear-gradient`, `radial-gradient`, `conic-gradient` in any `.css` or `.blade.php` file.
   - **FORBIDDEN**: Bright/neon/oversaturated colors (e.g., `#ff0000`, `#ff6600`, `#f39c12`, `#00ff00`).
   - **REQUIRED**: Flat, muted, earthy palette (`#F7F5F0` background, `#FFFFFF` surface, `#EFECE6` subtle surface, `#DDD7CD` border, `#1F2421` primary text, `#5C635E` secondary text, `#3D5A4C` primary accent, `#8C6244` secondary accent).
