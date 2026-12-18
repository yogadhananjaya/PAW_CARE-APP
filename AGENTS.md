# AGENTS.md — PAWCARE Laravel Engineering & Design Standards

## Architecture & Clean Code
- **Framework**: Laravel (MVC + Service Layer + FormRequest Validation).
- **Thin Controllers**: Controllers only handle HTTP request/response, delegate business logic to `app/Services/*`, and use FormRequests or strict validation.
- **Eloquent & Safety**: Use Eloquent relationships, parameter binding, and `DB::transaction()` for multi-step mutations (adoption submission, health record vaccination stock decrement, cage placement). Never interpolate raw SQL strings.
- **Zero Redundancy**: Do not leave unused files, `scratch/` scripts, `.txt` dumps, duplicate views, or dead code. Keep helpers centralized.

## Anti-Slop & Design Taste
- **No Gradients**: Never use `linear-gradient`, `radial-gradient`, or `conic-gradient` anywhere in CSS or Blade templates.
- **Muted, Earthy Flat Palette**: Avoid bright, neon, or oversaturated colors. Use calm, readable flat surfaces (`#F7F5F0`, `#FFFFFF`, `#EFECE6`) with muted sage (`#3D5A4C`) and muted clay (`#8C6244`) accents.
- **Intentional UI**: Clean typography (`Plus Jakarta Sans`), generous whitespace, crisp 1px borders (`#DDD7CD`), clear hierarchy, and zero generic AI decorative clutter.
