# Aberdeen Mumbai

Custom WordPress theme for Aberdeen Mumbai (`wp-content/themes/aberdeen-mumbai`).

## Assets & Build Directory

Compiled assets in `build/` are intentionally tracked in Git (not listed in `.gitignore`) so deployments can use the prebuilt files directly without running a build step on the server.

## Branching Workflow

- `main` — Production
- `uat` — User Acceptance Testing (branched from `main`)
- `dev` — Active development (branched from `uat`)
