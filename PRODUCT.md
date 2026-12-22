# Product

## Register

product

## Users

- **Presenters and workshop hosts** creating a feedback form in seconds before or after a talk, displaying the QR code on the closing slide, and reviewing results afterward.
- **Teams and project groups** running quick anonymous retrospectives or pulse checks without setting up accounts.
- **Product and web app makers** collecting lightweight, anonymous feedback on web apps, prototypes, or releases via link or code.
- **Participants and respondents** scanning a QR code on a smartphone (often in a lecture hall, meeting room, or on the go) or opening a shared link, expecting to finish in under 30 seconds with zero login friction.

## Product Purpose

Feedbacksafe is a zero-account, privacy-friendly anonymous feedback tool. Users create a form with star ratings and text questions, share a public code or QR code (valid for 28 days), collect anonymous responses, and inspect or export results as CSV via a permanent private code.

Success looks like:
- Respondents complete a feedback form on a smartphone in under 30 seconds without confusion or friction.
- Creators generate a form, present or copy the shareable link and QR code effortlessly, and read or export results cleanly.

## Brand Personality

**Calm, precise, trustworthy** (like a well-crafted small utility).

- **Voice and tone:** Direct, plain German ("Du"), helpful without marketing fluff or filler. Every label and hint earns its place.
- **Tool references:** Linear (precision and restraint), iA Writer (focus on content, zero clutter), Tally (effortless form creation and filling).

## Anti-references

- **Generic enterprise survey tools** (SurveyMonkey, Google Forms, LimeSurvey): clunky multi-step chrome, dated form widgets, bureaucratic tone.
- **Loud marketing SaaS / AI-slop templates**: generic purple gradients, box-inside-box card stacks, decorative hero banners, empty slogans.
- **Gamified feedback tools**: confetti, emoji overload, bouncy animations, gimmicky engagement tricks.
- **Bloated admin dashboards**: KPI tile walls, nested sidebars, unnecessary navigation chrome.

## Design Principles

1. **Speed to completion first.** The respondent flow on mobile must feel instantaneous: clear questions, effortless touch targets, one decisive submit action.
2. **Quiet utility over decoration.** Every surface, border, and control serves a task. Remove container clutter so questions, codes, and results stand out directly.
3. **Shareability as a primary state.** After creation, the public link, short code, QR code, and private results code are the core output and deserve clear hierarchy and reliable one-tap copy/presentation.
4. **Readable results at a glance.** Ratings, distributions, and text answers should scan cleanly on both desktop and mobile, with CSV export always within reach.
5. **Trust through clarity.** Privacy and anonymity (no login, no cookies, no tracking) are communicated through calm, transparent UI rather than loud badges.

## Accessibility & Inclusion

- **Target standard:** WCAG 2.1 AA across all pages (contrast, semantic landmarks, proper form labels and error feedback).
- **Keyboard and screen reader support:** Every control, especially star ratings and question reordering, must be fully operable via keyboard and announce state clearly to assistive technology.
- **Touch and mobile ergonomics:** Generous tap targets (at least 44x44 px) for smartphone respondents scanning QR codes.
- **Motion sensitivity:** Respect `prefers-reduced-motion` and keep transitions subtle and purposeful.
