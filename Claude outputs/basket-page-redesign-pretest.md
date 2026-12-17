# Basket tests – pre-test plans (final)

**Agreed:** 26 Nov 2026 · **Source:** GA4, YouGarden – GA4 property
**Baseline window:** Sun 11 Oct – Sat 21 Nov 2026 (6 full weeks, unsampled) – excludes the late-September spike

## Shared settings (both tests)

| | |
|---|---|
| Split | **Manual 50/50** control vs variant (not Multi-Armed Bandit – these plans use fixed-sample statistics) |
| Duration | **6 weeks** (whole weeks) |
| Confidence | **90%, one-sided** (testing "is the variant better?") |
| Power | **70%** |
| Minimum worthwhile lift | **+0.9pp** |
| Order value | £22.24 product (GA4 purchase revenue, incl. VAT) / £28.87 incl. delivery |
| Value of 1% relative uplift | **≈ £39k/yr** product revenue (≈ £51k/yr incl. delivery) – ~175k orders/yr |
| Run order | **One after the other, not at the same time** (both change the basket for the same users) |

## Test 1 – Basket page redesign
New basket page design, brought in line with the new basket slide-out.

| | |
|---|---|
| Primary metric | Basket page (`vieword.csp`) → purchase, users |
| **Baseline** | **38.4%** (13,907 of 36,253) |
| Baseline by device (8 wks, directional) | Mobile 41.3% · Desktop 48.1% · Tablet 41.3% |
| Users in 6 weeks | 36,253 (~18,100 per variant) |
| **MDE** | **+0.92pp** (38.4% → 39.3%, ≈2.4% relative) |
| Value of MDE | ≈ £94k/yr product (≈ £122k incl. delivery) |
| For reference | 6 wks two-sided 80% power: MDE 1.27pp · 4 wks two-sided: 1.56pp |

## Test 2 – Slide-out basket
Basket opens as a slide-out drawer on add to basket.

| | |
|---|---|
| Primary metric | add_to_cart → purchase, users |
| **Baseline** | **35.6%** (13,821 of 38,777) |
| Baseline by device (8 wks, directional) | Mobile 38.0% · Desktop 45.1% · Tablet 37.7% |
| Users in 6 weeks | 38,777 (~19,400 per variant) |
| **MDE** | **+0.88pp** (35.6% → 36.5%, ≈2.5% relative) |
| Value of MDE | ≈ £97k/yr product (≈ £126k incl. delivery) |
| Secondary metrics | add_to_cart → begin_checkout (52.1%), basket page views per user, AOV, £1 plant-food add-on, offer-code use |
| Tracking to add | `drawer_open`, `drawer_checkout_click`, `drawer_view_basket_click`, `drawer_upsell_add`, `drawer_qty_change` / `drawer_remove` |
| For reference | 6 wks two-sided 80% power: MDE 1.21pp · 4 wks two-sided: 1.48pp |

## Decision rule (both)

- **Significant positive** (one-sided p < 0.10, variant ahead) → ship.
- **Not significant** → ship only if wanted for consistency and the variant is not behind control; a lift of 1–2.4% may still be real.
- **Variant behind control** → don't ship, whatever the p-value; review the design.

## Reading results

- Crazy Egg / Varify show **two-sided** p-values → **halve** them for the one-sided read (only when the variant is ahead).
- One-sided / two-sided is fixed **before launch** – don't switch after seeing results.
- Don't stop early. Device splits are directional only.
- Conversion fell from ~9.6% to ~4.9% per user (site-wide) between late Sep and late Nov: compare control vs variant only, never against earlier months.

## GA4 setup (funnel exploration)

Closed funnel, "is indirectly followed by", no time limit, no segments, breakdown Device category, aim for 100% (green tick) or ≥90% sampling.
- Test 1: Page location contains `vieword.csp` → Event name = `purchase`
- Test 2: Event name = `add_to_cart` → Event name = `purchase`

## Formulas

- Sample size per variant: n = (z_α + z_β)² × [p₁(1−p₁) + p₂(1−p₂)] / (p₂ − p₁)²
  (90% one-sided z_α = 1.282; 70% power z_β = 0.524 · 90% two-sided z = 1.645; 80% power z = 0.842)
- MDE for fixed n: ≈ (z_α + z_β) × √(2p(1−p)/n)
- Significance: pooled p = (convA + convB)/(nA + nB); SE = √[p(1−p)(1/nA + 1/nB)]; z = (CR_B − CR_A)/SE
  - two-sided p = 2 × (1 − Φ(|z|)) · one-sided p = 1 − Φ(z)

Calculator: https://claude.ai/artifact/Qt8gGKuoiT3Q8wJzovjfT7

---

# Test result – Basket: Payment Options, Control vs Variant 7/11 – Desktop

**Ran:** 16 Oct – 26 Nov 2026 (42 days) · desktop · basket page (`vieword.csp`) · Crazy Egg, goal = purchase (CE script, total order amount)

| | Visitors | Purchases | CR | Revenue | AOV | Rev / visitor |
|---|---|---|---|---|---|---|
| Control | 6,359 | 2,667 | 41.94% | £99,638 | £37.36 | £15.67 |
| Variant | 6,708 | 2,971 | 44.29% | £108,651 | £36.57 | £16.20 |
| Lift | | | **+2.35pp (+5.6%)** | | −2.1% | **+3.4%** |

- Significant: z = 2.71, p = 0.007 two-sided (0.003 one-sided). 90% CI for the lift: +0.9pp to +3.8pp.
- Uneven split (48.7% / 51.3%): expected if the test used Crazy Egg's Multi-Armed Bandit (traffic shifts toward the leader). If it was set to a manual 50/50 split, it's a sample ratio mismatch (p = 0.002) to investigate. Under MAB, the simple z-test is approximate – the split here is mild, so the result stands.
- CE order value (£37.36) ≈ GA4 desktop product + delivery (£35.88), so CE revenue = total order incl. delivery & VAT.

**Pre-test baseline (GA4, desktop, 13 Sep – 10 Oct 2026):** 11,076 basket users, 51.2% → purchase.
(GA4 and CE count visitors differently – use CE for lift, GA4 for scale.)

## Value if shipped (12 months desktop, GA4, 23 Nov 2025 – 21 Nov 2026, unsampled)

Desktop: 88,583 transactions · £2.63M product revenue · £0.55M delivery · basket users 129,905.

| Basis | Product revenue | Incl. delivery |
|---|---|---|
| **Central – revenue per visitor +3.4%** | **≈ £89k / yr** | ≈ £107k / yr |
| If the AOV dip is noise – conversion +5.6% | ≈ £147k / yr | ≈ £178k / yr |
| Low end of conversion CI (+2.2%) | ≈ £58k / yr | ≈ £70k / yr |

Assumes the relative lift holds through the spring peak (Mar–May ≈ 44% of desktop revenue).

## Post-ship check (GA4)

Funnel `vieword.csp` → `purchase`, breakdown Device category, 4 full weeks before vs 4 full weeks after shipping.
Lift ≈ (desktop after − before) − (mobile after − before). Sanity check only.
