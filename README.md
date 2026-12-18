# Lynxhub Theme (`lynxhub-theme`)

Thème WordPress personnalisé, rapide, sécurisé et **100 % Gutenberg natif** conçu pour [lynxhub.cloud](https://lynxhub.cloud).

## Points forts
- **Direction artistique lumineuse** : dégradé global violet profond → rose vif (`#4C1D95 → #9333EA → #EC4899`), cartes **glassmorphism** arrondies (`22px`) avec bordures dégradées orange (`#F97316 → #FBBF24 → #EA580C`) et lueur renforcée au survol.
- **Mode Clair / Sombre intégré** : bouton de bascule dans le header avec persistance `localStorage` et mode par défaut réglable dans le Customizer.
- **Navigation Sticky** : en-tête collé en haut au scroll avec flou d'arrière-plan (`backdrop-filter: blur(14px)`), logo personnalisable, bouton CTA orange et menu burger mobile accessible.
- **Gutenberg natif** : fichier `theme.json`, palette de couleurs et dégradés Lynxhub dans l'éditeur, styles éditeur, alignements larges et zéro dépendance externe.
- **Sécurité WordPress** : chargement via `wp_enqueue_style` / `wp_enqueue_script`, échappement systématique (`esc_html`, `esc_url`, `esc_attr`, `wp_kses_post`) et protection contre l'accès direct (`ABSPATH`).

## Installation sur WordPress
1. Téléchargez `lynxhub-theme.zip`.
2. Dans votre tableau de bord WordPress, allez dans **Apparence → Thèmes → Ajouter un thème → Téléverser un thème**.
3. Sélectionnez `lynxhub-theme.zip`, installez et activez.
4. Personnalisez le logo, les textes du Hero, les boutons CTA et le mode par défaut dans **Apparence → Personnaliser → Options Lynxhub**.

## Générer le fichier `.zip` depuis le dépôt
```bash
git archive --format=zip --prefix=lynxhub-theme/ -o lynxhub-theme.zip HEAD
```
