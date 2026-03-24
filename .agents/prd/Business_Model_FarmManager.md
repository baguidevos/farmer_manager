# FarmManager - Modèle Économique SaaS

## 1. Résumé Exécutif

FarmManager adopte un modèle **SaaS (Software as a Service)** avec une stratégie **Freemium** permettant d'attirer un large public tout en maximisant la valeur vie client (LTV). Le modèle est conçu pour servir les élevages de toutes tailles, des petits producteurs aux grandes exploitations industrielles.

### Chiffres Clés

| Métrique | Valeur Cible |
|----------|--------------|
| Prix Moyen Mensuel (ARPU) | 49€ - 299€/mois |
| Coût d'Acquisition Client (CAC) | 50-80€ |
| Valeur Vie Client (LTV) | 1 200€ - 7 176€ |
| Ratio LTV:CAC Cible | > 3:1 |
| Taux de Rétention Annuel | > 85% |
| Taux de Conversion Freemium → Payant | > 10% |

---

## 2. Structure des Abonnements

### 2.1 Plans Tarifaires

| Fonctionnalité | **Starter** | **Pro** | **Business** | **Enterprise** |
|----------------|:-----------:|:-------:|:------------:|:--------------:|
| **Prix** | **Gratuit** | **49€/mois** | **149€/mois** | **299€/mois** |
| **Prix Annuel** | 0€ | 470€/an | 1 430€/an | 2 870€/an |
| **Économies** | - | -20% | -20% | -20% |
| **Animaux** | 10 | 50 | 200 | Illimité |
| **Espèces** | 1 | 3 | Toutes | Toutes |
| **Utilisateurs** | 1 | 3 | 10 | Illimité |
| **Stock Matières Premières** | 5 | 20 | 100 | Illimité |
| **Formules Alimentaires** | 2 | 10 | 50 | Illimité |
| **Traçabilité** | 30 jours | 1 an | 5 ans | Illimité |
| **Export Rapports** | Non | PDF | PDF + Excel | PDF + Excel + CSV |
| **API Access** | Non | Non | Non | Oui |
| **Support** | FAQ | Email | Prioritaire | Dédié + Téléphone |
| **Sauvegarde** | 7 jours | 30 jours | 1 an | Illimité |

### 2.2 Fonctionnalités par Plan

#### 🆓 Plan Starter (Gratuit)
```
✅ Dashboard basique
✅ Gestion jusqu'à 10 animaux
✅ 1 espèce animale
✅ 1 utilisateur
✅ Suivi basique (naissance, décès)
✅ Historique 30 jours
✅ Alertes email basiques

❌ Gestion alimentation (verrouillé)
❌ Formules personnalisées (verrouillé)
❌ Distribution automatique (verrouillé)
❌ Traçabilité avancée (verrouillé)
❌ Rapports PDF/Excel (verrouillé)
❌ Multi-espèces (verrouillé)
❌ Lots d'animaux avancés (verrouillé)
❌ Support prioritaire (verrouillé)
```

#### ⭐ Plan Pro (49€/mois)
```
✅ Tout Starter +
✅ Gestion jusqu'à 50 animaux
✅ 3 espèces animales
✅ 3 utilisateurs
✅ Gestion stocks (20 matières premières)
✅ 10 formules alimentaires
✅ Distribution par kg/jour
✅ Historique 1 an
✅ Rapports PDF
✅ Alertes SMS
✅ Support email

❌ Toutes espèces (verrouillé)
❌ API Access (verrouillé)
❌ Rapports Excel (verrouillé)
❌ Historique 5 ans (verrouillé)
❌ Utilisateurs illimités (verrouillé)
```

#### 💼 Plan Business (149€/mois)
```
✅ Tout Pro +
✅ Gestion jusqu'à 200 animaux
✅ Toutes espèces (caprins, volailles, bovins, ovins, porcins)
✅ 10 utilisateurs
✅ Stocks illimités
✅ Formules illimitées
✅ Distribution automatique planning
✅ Historique 5 ans
✅ Rapports PDF + Excel
✅ Graphiques avancés
✅ Multi-exploitations (à venir)
✅ Support prioritaire
✅ Webinaires mensuels

❌ API Access (verrouillé)
❌ Utilisateurs illimités (verrouillé)
❌ Support dédié (verrouillé)
```

#### 🏢 Plan Enterprise (299€/mois)
```
✅ Tout Business +
✅ Animaux illimités
✅ Utilisateurs illimités
✅ API Access complète
✅ Historique illimité
✅ Sauvegarde illimitée
✅ SSO / LDAP
✅ Formation personnalisée
✅ Support dédié + téléphone
✅ SLA 99.9%
✅ Personnalisation blanche (white-label)
✅ Intégrations tierces
```

---

## 3. Fonctionnalités Verrouillées Détaillées

### 3.1 Module Gestion Alimentation

| Sous-fonctionnalité | Starter | Pro | Business | Enterprise |
|---------------------|:-------:|:---:|:--------:|:----------:|
| Consultation stocks | ❌ | ✅ | ✅ | ✅ |
| Alertes stock bas | ❌ | ✅ | ✅ | ✅ |
| Création formules | ❌ | ❌ | ✅ | ✅ |
| Calcul nutritionnel auto | ❌ | ❌ | ✅ | ✅ |
| Préparation automatique | ❌ | ❌ | ✅ | ✅ |
| Distribution planning | ❌ | ❌ | ✅ | ✅ |
| Historique distribution | ❌ | ❌ | ✅ | ✅ |

**Justification** : La gestion alimentaire est le différenciateur principal de FarmManager. La verrouiller en Freemium encourage l'upgrade.

### 3.2 Module Traçabilité

| Sous-fonctionnalité | Starter | Pro | Business | Enterprise |
|---------------------|:-------:|:---:|:--------:|:----------:|
| Historique 30 jours | ✅ | ✅ | ✅ | ✅ |
| Historique 1 an | ❌ | ✅ | ✅ | ✅ |
| Historique 5 ans | ❌ | ❌ | ✅ | ✅ |
| Historique illimité | ❌ | ❌ | ❌ | ✅ |
| Export PDF | ❌ | ✅ | ✅ | ✅ |
| Export Excel | ❌ | ❌ | ✅ | ✅ |
| Traçabilité chaîne complète | ❌ | ❌ | ✅ | ✅ |
| Certification conformité | ❌ | ❌ | ❌ | ✅ |

**Justification** : La traçabilité 5+ ans est critique pour les exploitations certifiées et l'export. Monétisable vers les pros.

### 3.3 Module Multi-Espèces

| Espèce | Starter | Pro | Business | Enterprise |
|--------|:-------:|:---:|:--------:|:----------:|
| Volailles | ✅ | ✅ | ✅ | ✅ |
| Caprins | ❌ | ✅ | ✅ | ✅ |
| Ovins | ❌ | ✅ | ✅ | ✅ |
| Bovins | ❌ | ❌ | ✅ | ✅ |
| Porcins | ❌ | ❌ | ✅ | ✅ |
| Espèces personnalisées | ❌ | ❌ | ❌ | ✅ |

**Justification** : Couvre 80% des petits élevages avec 1-3 espèces. Les bovins/porcs nécessitent plus de complexité.

---

## 4. Stratégie de Monétisation

### 4.1 Sources de Revenus

```
Revenus Récurrents (MRR)
├── Abonnements mensuels (85%)
├── Abonnements annuels (10%)
└── Add-ons / Upsells (5%)
```

### 4.2 Revenus Additionnels

| Source | Description | Potentiel |
|--------|-------------|-----------|
| **Formation en ligne** | Tutoriels vidéo premium | 500-2000€/cours |
| **Certifications** | Formations certifiantes | 100-300€/certification |
| **Marketplace** | Vente fournitures agricoles | 5-15% commission |
| **Intégrations** | Connexion matérieel (balance, RFID) | 10-30€/mois par intégration |
| **API Developer** | Accès API pour développeurs tiers | 99-499€/mois |

### 4.3 Modèle de Tarification Usage

Pour les très grandes exploitations (>1000 animaux), proposer un modèle hybride :

```
Base Pro/Business + 0.10€/animal au-delà du seuil
Exemple: 500 animaux sur plan Pro(50) = 49€ + (500-50)*0.10€ = 94€/mois
```

---

## 5. Stratégie Freemium

### 5.1 Objectifs du Freemium

1. **Acquisition** : Réduire le friction d'entrée à zéro
2. **Activation** : Montrer la valeur en < 5 minutes
3. **Conversion** : Push naturel vers paid via limites
4. **Rétention** : Engager l'utilisateur quotidiennement

### 5.2 Funnel de Conversion

```
┌─────────────────────────────────────────────────────────────┐
│                     ENTONNOIR CONVERSION                     │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  Visiteurs Website                                           │
│       │                                                      │
│       ▼                                                      │
│  Inscription Gratuite (Starter)      100%                   │
│       │                                                      │
│       ▼                                                      │
│  Activation (ajout premier animal)   ~60%                   │
│       │                                                      │
│       ▼                                                      │
│  Engagement (utilisation régulière)  ~40%                   │
│       │                                                      │
│       ▼                                                      │
│  Hit Limite (10 animaux ou 30j)     ~25%                   │
│       │                                                      │
│       ▼                                                      │
│  Trial Pro (7 jours gratuit)        ~15%                   │
│       │                                                      │
│       ▼                                                      │
│  Conversion Payant                  ~10%                  │
│       │                                                      │
│       ▼                                                      │
│  LTV Maximisation                    Moyenne 24 mois         │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

### 5.3 Tactiques de Conversion

| Tactique | Trigger | Action |
|----------|---------|--------|
| **Pop-up limite** | 10ème animal ajouté | "Atteignez vos limites ? Passez à Pro pour 200+ animaux" |
| **Banner sticky** | 70% limite atteinte | Barre horizontale avec CTA upgrade |
| **Nudge email** | 2 semaines d'inactivité | Email avec tips + CTA essai Pro |
| **Social proof** | Page pricing | "200+ élevages utilisent FarmManager Pro" |
| **Trial extend** | Fin trial | "Prolongez votre essai de 7 jours" |

---

## 6. Analyse Financière

### 6.1 Projections de Revenus (3 ans)

| Année | Utilisateurs Actifs | % Payants | MRR Moyen | MRR Total | ARR |
|-------|---------------------|-----------|-----------|-----------|-----|
| Année 1 | 500 | 8% | 75€ | 3 000€ | 36 000€ |
| Année 2 | 2 500 | 12% | 85€ | 25 500€ | 306 000€ |
| Année 3 | 10 000 | 15% | 95€ | 142 500€ | 1 710 000€ |

### 6.2 Unités Économiques

| Métrique | Calcul | Valeur |
|----------|--------|--------|
| **CAC** | Marketing + Sales / Clients acquis | 60€ |
| **ARPU** | Revenus Mensuels / Utilisateurs Payants | 85€ |
| **LTV** | ARPU × Marge Brute × Rétention (mois) | 1 632€ |
| **LTV:CAC** | LTV / CAC | 27:1 |
| **Payback Period** | CAC / (ARPU × Marge) | 1.5 mois |
| **Churn Mensuel** | Clients perdus / Clients début | 3% |

### 6.3 Coûts Operatoires

| Poste | Coût Mensuel | Par Client (500) |
|-------|-------------|-------------------|
| Infrastructure (serveurs, CDN) | 300€ | 0.60€ |
| Support client | 1 500€ | 3.00€ |
| Marketing digital | 2 000€ | 4.00€ |
| Développement | 8 000€ | 16.00€ |
| **Total** | **11 800€** | **23.60€** |
| **Marge Brute** | - | **72%** |

---

## 7. Stratégie de Prix Psychologique

### 7.1 Techniques Utilisées

| Technique | Application |
|-----------|-------------|
| **Ancrage** | Afficher Enterprise (299€) à côté de Pro (49€) |
| **Découpage** | Prix mensuel avec mention "ou 470€/an" |
| **Freemium généreux** | Starter réellement utile, pas un demo |
| **Essai gratuit** | 14 jours sans carte bancaire |
| **Satisfaction guarantee** | 30 jours satisfait ou remboursé |
| **Prix ronds** | 49€ au lieu de 47.99€ (crédibilité) |

### 7.2 Comparaison Concurrents

| Concurrent | Prix Concurrent | Position FarmManager |
|-----------|-----------------|----------------------|
| Farmbrite | 59€/mois (Basic) | Meilleure valeur Starter |
| AgriWebb | 99€/mois (minimum) | 50% moins cher Pro |
| Herdwatch | 79€/mois + 0.50€/animal | Simplifié, prévisible |
| CowManager | 200€/mois | Cible premium |

---

## 8. Intégrations Monetisables

### 8.1 Écosystème Add-ons

| Intégration | Prix | Part FarmManager |
|-------------|------|------------------|
| **Balance connectée** | 5€/mois | 30% |
| **Lecteur RFID** | 10€/mois | 30% |
| **Capteurs IoT** | 15€/mois | 30% |
| **Vétérinaire en ligne** | 29€/mois | 20% |
| **Nutritionniste IA** | 19€/mois | 40% |
| **Assurance bétail** | Commission 5% | 5% |

### 8.2 Marketplace Partenaires

```
┌─────────────────────────────────────────────────────────────┐
│                    FARM MANAGER MARKETPLACE                  │
├─────────────────────────────────────────────────────────────┤
│                                                              │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐     │
│  │Aliments  │  │Matériel  │  │Services  │  │Formation │     │
│  │  Bio     │  │ RFID     │  │ Vétérin. │  │  Vidéo   │     │
│  │ 15%     │  │  10%     │  │  20%     │  │  30%     │     │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘     │
│                                                              │
└─────────────────────────────────────────────────────────────┘
```

---

## 9. Conformité et Legal

### 9.1 Aspects Légaux

| Sujet | Exigence | Impact Monetisation |
|-------|----------|---------------------|
| **RGPD** | Consentement, effacement | Nécessaire pour UE |
| **Données agricoles** | Localisation Cloud | Options on-premise Enterprise |
| **Facturation** | TVA,factures conformes | Intégration comptable |
| **Paiements** | Stripe/PayPal | Frais 2-3% à intégrer |

### 9.2 Modèle de Contrat

- **Gratuit** : CGU acceptées, aucune garantie
- **Pro/Business** : SLA 99.5%, support 48h
- **Enterprise** : SLA 99.9%, credits compensations

---

## 10. Recommandations

### Court Terme (0-6 mois)
1. Lancer avec Starter + Pro uniquement
2. Test A/B sur prix Pro (39€ vs 49€ vs 59€)
3. Implementer analytics funnel conversion
4. Onboarding email drip campaign

### Moyen Terme (6-18 mois)
1. Ajouter Business plan avec beta testers
2. Lancer marketplace avec 5-10 partenaires
3. Développer интеграции IoT
4. Expansion Francophone (France, Belgique, Afrique)

### Long Terme (18-36 mois)
1. Lancer Enterprise avec white-label
2. IPO ou levée de fonds Serie A
3. Expansion internationale (Espagne, Brésil)
4. Acquisitions (logiciels complémentaires)

---

## Annexe : Matrice de Décision Upgrade

| Condition | Action | Message |
|-----------|--------|---------|
| > 10 animaux | Pop-up | "Vous avez {n} animaux. Pro supporte jusqu'à 50." |
| > 30 jours historique | Banner | "Conservez 1 an d'historique avec Pro" |
| > 3 utilisateurs | Modal | "Pro inclut 3 utilisateurs. Gérez votre équipe." |
| 1ère naissance | Nudge | "Suivez la croissance avec Pro (graphiques)" |
| Export PDF | CTA | "Exportez en PDF avec Pro - Essai gratuit 14j" |

---

*Document généré le 22 mars 2026*
*Version 1.0*
*Auteur : FarmManager Product Team*
