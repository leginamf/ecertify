<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sertifikat Siap Diunduh - Certify</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 38px 24px 56px;
            font-family: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
            background: #FAF7F2;
            color: #2B1D14;
        }

        .container { max-width: 1120px; margin: auto; }
        .page-heading { margin: 0 0 28px; }
        .eyebrow {
            margin: 0 0 9px;
            color: #7C4D2B;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .page-heading h1 { margin: 0; font-size: clamp(26px, 4vw, 36px); letter-spacing: -1px; color: #241710; }
        .page-heading p { margin: 9px 0 0; color: #6F5B4D; line-height: 1.6; }
        .certificate-card {
            margin-bottom: 22px;
            padding: 22px;
            border: 1px solid #E6DCD0;
            border-radius: 16px;
            background: #FFFFFF;
            box-shadow: 0 8px 26px rgba(62, 39, 25, 0.05);
        }
        .participant-bar {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 18px;
        }
        .participant-number {
            display: grid;
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            place-items: center;
            border-radius: 12px;
            background: #EFE5D8;
            color: #633B1F;
            font-size: 13px;
            font-weight: 700;
        }
        .participant-info { min-width: 0; flex: 1; }
        .participant-info h2 {
            margin: 0;
            overflow: hidden;
            font-size: 16px;
            color: #2B1D14;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .participant-info p { margin: 4px 0 0; color: #6F5B4D; font-size: 13px; }
        .certificate {
            width: 100%;
            max-width: 920px;
            aspect-ratio: 1.414 / 1;
            padding: 2.2%;
            background: #f5f0e5;
            margin: 0 auto;
        }
        .certificate-inner {
            width: 100%;
            height: 100%;
            padding: 12px;
            background: #fffdf8;
            border: 1px solid #b99252;
        }
        .certificate-layout {
            position: relative;
            display: flex;
            width: 100%;
            height: 100%;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 3.5% 7%;
            border: 1px solid #e2d4b8;
            text-align: center;
            color: #243650;
        }
        .certificate-layout::before, .certificate-layout::after {
            position: absolute;
            width: 24%;
            height: 1px;
            background: #d7c49c;
            content: "";
        }
        .certificate-layout::before { top: 10%; left: 38%; }
        .certificate-layout::after { bottom: 10%; left: 38%; }
        .certificate-corner {
            position: absolute;
            width: 28px;
            height: 28px;
            border-color: #b99252;
            border-style: solid;
        }
        .certificate-corner--top-left { top: 10px; left: 10px; border-width: 1px 0 0 1px; }
        .certificate-corner--top-right { top: 10px; right: 10px; border-width: 1px 1px 0 0; }
        .certificate-corner--bottom-left { bottom: 10px; left: 10px; border-width: 0 0 1px 1px; }
        .certificate-corner--bottom-right { right: 10px; bottom: 10px; border-width: 0 1px 1px 0; }
        .certificate-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            max-width: 90%;
            margin: 0 auto clamp(6px, 1.5%, 14px);
            overflow: hidden;
            color: #64748b;
            font-size: clamp(8px, 1vw, 12px);
            font-weight: 700;
            letter-spacing: 1.5px;
            text-overflow: ellipsis;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .certificate-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: clamp(10px, 2vw, 22px);
            width: 100%;
            margin: 0 auto clamp(4px, 1%, 10px);
        }
        .certificate-logo-item {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
        }
        .certificate-logo-item img {
            max-height: clamp(24px, 4.2vw, 44px);
            max-width: clamp(54px, 9vw, 96px);
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        .certificate-brand-mark {
            display: grid;
            width: 21px;
            height: 21px;
            flex: 0 0 21px;
            place-items: center;
            border: 1px solid #b99252;
            border-radius: 50%;
            color: #9a7437;
            font-family: Georgia, serif;
            font-size: 12px;
            letter-spacing: 0;
        }
        .certificate-eyebrow {
            margin: 0;
            color: #9a7437;
            font-size: clamp(8px, 1vw, 12px);
            font-weight: 700;
            letter-spacing: clamp(1.5px, .4vw, 4px);
        }
        .certificate-number {
            margin: 4px 0 2px;
            color: #64748b;
            font-size: clamp(8px, 1vw, 11.5px);
            font-weight: 600;
            letter-spacing: 0.8px;
        }
        .certificate-title {
            max-width: 90%;
            margin: 6px 0 8px;
            color: #1d2d46;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(18px, 3vw, 34px);
            font-weight: 500;
            line-height: 1.12;
        }
        .certificate-presented { margin: 3px 0; color: #68758a; font-size: clamp(9px, 1.2vw, 14px); }
        .participant-name {
            max-width: 94%;
            margin: 4px 0;
            color: #1d2d46;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(20px, 3.4vw, 38px);
            font-weight: 600;
            line-height: 1.1;
        }
        .certificate-divider { display: flex; width: 100%; align-items: center; justify-content: center; margin: 6px 0; }
        .certificate-divider::before, .certificate-divider::after { width: 38px; height: 1px; background: #d7c49c; content: ""; }
        .certificate-divider span { width: 6px; height: 6px; margin: 0 8px; transform: rotate(45deg); background: #b99252; }
        .participant-institution { margin: 1px 0 4px; color: #718096; font-size: clamp(8px, 1vw, 12px); }
        .event-description {
            max-width: 78%;
            margin: 4px 0;
            color: #59677c;
            font-size: clamp(8px, 1vw, 12px);
            line-height: 1.45;
        }
        .certificate-footer {
            display: flex;
            width: 100%;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
            margin-top: clamp(10px, 2%, 18px);
        }
        .certificate-date {
            display: flex;
            max-width: 38%;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
        }
        .footer-label, .footer-value { display: block; }
        .footer-label { color: #8993a2; font-size: 8px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
        .footer-value { margin-top: 4px; color: #46556c; font-size: clamp(10px, 1.25vw, 14px); font-weight: 600; }
        .certificate-signature {
            display: flex;
            width: 44%;
            min-width: 210px;
            flex-direction: column;
            align-items: center;
        }
        .qr-wrapper {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 8px;
        }
        .qr-scan-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 2px;
            color: #334155;
            line-height: 1;
        }
        .certificate-qr-area {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
        }
        .signer-qr {
            width: 76px;
            height: 76px;
            max-width: 76px;
            max-height: 76px;
            object-fit: contain;
            display: block;
        }
        .signature { display: block; width: 250px; max-width: 100%; height: 86px; flex: 0 0 auto; object-fit: contain; }
        .signature-placeholder { height: 76px; margin-bottom: 8px; }
        .signature-line { display: block; width: 100%; height: 1px; background: #aeb8c6; }
        .signer-name { max-width: 100%; margin-top: 5px; overflow: hidden; color: #34445c; font-size: clamp(11px, 1.35vw, 15px); font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .signer-position { margin-top: 2px; color: #7a8798; font-size: clamp(10px, 1.15vw, 13px); }

        .certificate--modern-blue .certificate-inner { border-color: #477eaa; background: #f9fcff; }
        .certificate--modern-blue .certificate-layout { border-color: #c3d7e8; color: #203c5a; }
        .certificate--modern-blue .certificate-layout::before, .certificate--modern-blue .certificate-layout::after { background: #c3d7e8; }
        .certificate--modern-blue .certificate-corner { border-color: #477eaa; }
        .certificate--modern-blue .certificate-brand-mark { border-color: #477eaa; color: #477eaa; }
        .certificate--modern-blue .certificate-eyebrow { color: #477eaa; }
        .certificate--modern-blue .certificate-divider::before, .certificate--modern-blue .certificate-divider::after { background: #c3d7e8; }
        .certificate--modern-blue .certificate-divider span { background: #477eaa; }
        .certificate--academic-green .certificate-inner { border-color: #538168; background: #fbfdfb; }
        .certificate--academic-green .certificate-layout { border-color: #c5d8ca; color: #244b36; }
        .certificate--academic-green .certificate-layout::before, .certificate--academic-green .certificate-layout::after { background: #c5d8ca; }
        .certificate--academic-green .certificate-corner { border-color: #538168; }
        .certificate--academic-green .certificate-brand-mark { border-color: #538168; color: #538168; }
        .certificate--academic-green .certificate-eyebrow { color: #47775b; }
        .certificate--academic-green .certificate-divider::before, .certificate--academic-green .certificate-divider::after { background: #c5d8ca; }
        .certificate--academic-green .certificate-divider span { background: #538168; }
        .certificate--classic-black .certificate-inner { border-color: #5b6573; background: #fff; }
        .certificate--classic-black .certificate-layout { border-color: #d4d8de; color: #202a38; }
        .certificate--classic-black .certificate-layout::before, .certificate--classic-black .certificate-layout::after { background: #d4d8de; }
        .certificate--classic-black .certificate-corner { border-color: #5b6573; }
        .certificate--classic-black .certificate-brand-mark { border-color: #5b6573; color: #3f4a59; }
        .certificate--classic-black .certificate-eyebrow { color: #4a5564; }
        .certificate--classic-black .certificate-divider::before, .certificate--classic-black .certificate-divider::after { background: #d4d8de; }
        .certificate--classic-black .certificate-divider span { background: #5b6573; }
        .certificate-header-zone,
        .certificate-header-top,
        .certificate-name-zone {
            display: flex;
            width: 100%;
            flex-direction: column;
            align-items: center;
        }
        .certificate--custom {
            position: relative;
            padding: 0;
            aspect-ratio: auto;
            background: transparent;
            overflow: hidden;
            container-type: inline-size;
        }
        .certificate--custom .certificate-bg {
            display: block;
            width: 100%;
            height: auto;
        }
        .certificate--custom .certificate-inner {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            padding: 0;
            border: none;
            background: transparent;
        }
        .certificate--custom .certificate-layout {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: stretch;
            justify-content: flex-start;
            width: 100%;
            height: 100%;
            padding: 0;
            border: none;
        }
        .certificate--custom .certificate-layout::before,
        .certificate--custom .certificate-layout::after,
        .certificate--custom .certificate-corner,
        .certificate--custom .certificate-divider,
        .certificate--custom .signature-line { display: none; }

        .certificate--custom .certificate-header-zone {
            height: 30%;
            padding: {{ !empty($logoImages) ? '4.5% 18% 0' : '7.5% 21% 0' }};
            justify-content: flex-start;
            flex-shrink: 0;
        }
        .certificate--custom .certificate-header-top {
            gap: {{ !empty($logoImages) ? '0.6cqi' : '0.85cqi' }};
        }
        .certificate--custom .certificate-logos {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.6cqi;
            width: 100%;
            margin: 0 auto 0.25cqi;
        }
        .certificate--custom .certificate-logo-item img {
            max-height: clamp(18px, 4.4cqi, 42px);
            max-width: clamp(36px, 9.5cqi, 96px);
            width: auto;
            height: auto;
            object-fit: contain;
            display: block;
        }
        .certificate--custom .certificate-brand {
            max-width: 100%;
            margin: 0;
            justify-content: center;
            gap: 0.9cqi;
            font-size: clamp(6.5px, 1.5cqi, 15px);
            letter-spacing: 0.16em;
        }
        .certificate--custom .certificate-brand-mark {
            width: clamp(12px, 2.5cqi, 26px);
            height: clamp(12px, 2.5cqi, 26px);
            flex: 0 0 auto;
            font-size: clamp(7px, 1.35cqi, 14px);
        }
        .certificate--custom .certificate-eyebrow {
            margin: 0;
            font-size: clamp(6.5px, 1.6cqi, 16.5px);
            letter-spacing: 0.28em;
        }
        .certificate--custom .certificate-number {
            margin: 0;
            font-size: clamp(6px, 1.25cqi, 13px);
            font-weight: 600;
            letter-spacing: 0.08em;
            color: #64748b;
        }
        .certificate--custom .certificate-title {
            max-width: 100%;
            margin: 0;
            font-size: clamp(12px, 3.6cqi, 38px);
            line-height: 1.15;
            overflow-wrap: break-word;
        }
        .certificate--custom .certificate-presented {
            margin: 0;
            font-size: clamp(7px, 1.7cqi, 17px);
        }
        .certificate--custom .certificate-name-zone {
            height: 24.6%;
            padding: 1.5% 14% 1.4%;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .certificate--custom .participant-name {
            max-width: 100%;
            margin: 0;
            font-size: clamp(15px, 4.7cqi, 48px);
            line-height: 1.1;
            overflow-wrap: break-word;
        }
        .certificate--custom .certificate-details {
            height: 9.9%;
            padding: 1.1% 19% 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            flex-shrink: 0;
            overflow: hidden;
        }
        .certificate--custom .participant-institution {
            max-width: 100%;
            margin: 0 0 0.4cqi;
            font-size: clamp(7px, 1.6cqi, 16px);
            font-weight: 700;
            color: #334155;
            overflow-wrap: break-word;
        }
        .certificate--custom .event-description {
            width: 100%;
            max-width: 100%;
            margin: 0;
            font-size: clamp(6.5px, 1.4cqi, 14.5px);
            line-height: 1.36;
            color: #475569;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
        .certificate--custom .certificate-footer {
            height: 31%;
            padding: 0 13%;
            display: flex;
            align-items: stretch;
            justify-content: space-between;
            gap: 0;
            margin: 0;
            flex-shrink: 0;
        }
        .certificate--custom .certificate-signature {
            width: 34%;
            min-width: 0;
            height: 100%;
            display: block;
            text-align: center;
        }
        .certificate--custom .signature-top {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            height: 47.5%;
            padding-bottom: 1cqi;
        }
        .certificate--custom .signature-top-inner {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-end;
            width: 100%;
        }
        .certificate--custom .signature-date {
            margin: 0 0 0.5cqi;
            font-size: clamp(7px, 1.6cqi, 16px);
        }
        .certificate--custom .signature {
            width: auto;
            max-width: 88%;
            height: auto;
            max-height: 76%;
            margin: 0 auto;
        }
        .certificate--custom .signature-placeholder {
            height: 4.5cqi;
            margin: 0;
        }
        .certificate--custom .signer-meta {
            padding-top: 1.6cqi;
        }
        .certificate--custom .signer-name {
            display: block;
            margin-top: 0;
            font-size: clamp(8px, 1.9cqi, 19px);
            line-height: 1.2;
            white-space: normal;
            overflow-wrap: break-word;
        }
        .certificate--custom .signer-position {
            display: block;
            margin-top: 0.3cqi;
            font-size: clamp(7px, 1.55cqi, 15.5px);
            line-height: 1.2;
        }
        .certificate--custom .certificate-qr-area {
            width: 34%;
            height: 100%;
            display: block;
            text-align: center;
        }
        .certificate--custom .qr-top {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            height: 47.5%;
            padding-bottom: 1cqi;
        }
        .certificate--custom .qr-top-inner {
            display: flex;
            align-items: flex-end;
            justify-content: center;
            width: 100%;
        }
        .certificate--custom .qr-wrapper {
            margin-bottom: 0;
        }
        .certificate--custom .signer-qr {
            width: clamp(22px, 7.6cqi, 76px);
            height: clamp(22px, 7.6cqi, 76px);
            max-width: none;
            max-height: none;
        }
        .certificate--custom .qr-scan-text {
            font-size: clamp(5px, 0.95cqi, 9.5px);
        }
        .certificate--custom .qr-caption {
            display: block;
            padding-top: 1.6cqi;
            font-size: clamp(6px, 1.2cqi, 12.5px);
            letter-spacing: 0.1em;
        }

        .download-button, .back-button, .edit-button {
            display: inline-flex;
            min-height: 42px;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 0 18px;
            border: 1px solid #D6C7B7;
            border-radius: 9px;
            background: #FFFFFF;
            color: #4B2B15;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: background .15s, border-color .15s, transform .15s;
        }
        .card-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 17px;
            align-items: center;
        }
        .download-button {
            border-color: #7C4D2B;
            background: #7C4D2B;
            color: #FFFFFF;
            box-shadow: 0 4px 12px rgba(124, 77, 43, 0.20);
        }
        .download-button:hover { transform: translateY(-1px); background: #633B1F; border-color: #633B1F; }
        .edit-button:hover, .back-button:hover { border-color: #7C4D2B; background: #F6F0E8; }
        .actions { display: flex; justify-content: flex-start; margin-top: 26px; }
        .download-icon { width: 16px; height: 16px; }

        .alert-banner {
            margin: 0 0 20px;
            padding: 13px 16px;
            border-radius: 10px;
            font-size: 13.5px;
            line-height: 1.5;
        }
        .alert-banner--success {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #065F46;
        }
        .alert-banner--error {
            background: #FEF2F2;
            border: 1px solid #FECACA;
            color: #991B1B;
        }
        .custom-badge {
            display: inline-block;
            margin-left: 8px;
            padding: 2px 8px;
            border-radius: 999px;
            background: #FEF3C7;
            color: #92400E;
            font-size: 11px;
            font-weight: 700;
            vertical-align: middle;
        }
        .edit-panel {
            margin-top: 18px;
            padding: 20px;
            border: 1px solid #E6DCD0;
            border-radius: 12px;
            background: #FAF7F2;
        }
        .edit-panel.is-hidden { display: none; }
        .edit-panel h3 {
            margin: 0 0 4px;
            font-size: 16px;
            color: #241710;
        }
        .edit-panel-sub {
            margin: 0 0 16px;
            font-size: 12.5px;
            color: #6F5B4D;
        }
        .edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        .edit-field--full { grid-column: 1 / -1; }
        .edit-field label {
            display: block;
            margin-bottom: 6px;
            font-size: 12.5px;
            font-weight: 700;
            color: #4B2B15;
        }
        .edit-field input, .edit-field textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #D6C7B7;
            border-radius: 8px;
            background: #FFFFFF;
            color: #2B1D14;
            font-family: inherit;
            font-size: 13.5px;
        }
        .edit-field textarea { min-height: 74px; resize: vertical; }
        .edit-field input:focus, .edit-field textarea:focus {
            outline: none;
            border-color: #7C4D2B;
            box-shadow: 0 0 0 3px rgba(124, 77, 43, 0.14);
        }
        .edit-panel-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 16px;
        }
        .scope-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
            background: rgba(15, 23, 42, 0.55);
        }
        .scope-modal-backdrop.is-open { display: flex; }
        .scope-modal {
            width: 100%;
            max-width: 460px;
            padding: 24px;
            border-radius: 14px;
            background: #FFFFFF;
            border: 1px solid #E6DCD0;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.22);
        }
        .scope-modal h3 {
            margin: 0 0 8px;
            font-size: 18px;
            color: #241710;
        }
        .scope-modal p {
            margin: 0 0 18px;
            font-size: 13.5px;
            line-height: 1.55;
            color: #6F5B4D;
        }
        .scope-modal-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .scope-btn {
            width: 100%;
            min-height: 42px;
            padding: 10px 14px;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .scope-btn--all {
            background: #7C4D2B;
            color: #FFFFFF;
        }
        .scope-btn--all:hover { background: #633B1F; }
        .scope-btn--single {
            background: #FAF7F2;
            border-color: #D6C7B7;
            color: #4B2B15;
        }
        .scope-btn--single:hover { border-color: #7C4D2B; background: #F3EAE0; }
        .scope-btn--cancel {
            background: transparent;
            color: #6F5B4D;
            font-weight: 600;
        }
        @media(max-width: 650px) {
            .edit-grid { grid-template-columns: 1fr; }
        }

        @media(max-width: 650px) {
            body { padding: 24px 12px 36px; }
            .certificate-card { padding: 12px; border-radius: 12px; }
            .participant-bar { margin-bottom: 12px; }
            .certificate { padding: 1.5%; }
            .certificate-inner { padding: 5px; }
            .certificate-layout { padding: 3% 6%; }
            .certificate-corner { width: 15px; height: 15px; }
            .certificate-corner--top-left { top: 5px; left: 5px; }
            .certificate-corner--top-right { top: 5px; right: 5px; }
            .certificate-corner--bottom-left { bottom: 5px; left: 5px; }
            .certificate-corner--bottom-right { right: 5px; bottom: 5px; }
            .certificate-layout::before { top: 10%; }
            .certificate-layout::after { bottom: 10%; }
            .footer-label { font-size: 6px; }
            .certificate-signature { width: 48%; min-width: 115px; }
            .signer-qr { width: 56px; height: 56px; max-width: 56px; max-height: 56px; }
            .signature { width: 180px; height: 58px; }
            .signature-placeholder { height: 56px; }
            .participant-number { width: 36px; height: 36px; flex-basis: 36px; }
        }

        @media print {
            body { padding: 0; background: white; }
            .page-heading, .participant-bar, .card-actions, .edit-panel, .actions, .alert-banner, .scope-modal-backdrop { display: none; }
            .container { max-width: none; }
            .certificate-card { margin: 0; padding: 0; border: 0; box-shadow: none; }
        }
    </style>
</head>
<body>
<main class="container">
    <header class="page-heading">
        <p class="eyebrow">Proses selesai</p>
        <h1>Sertifikat siap diunduh</h1>
        <p>{{ count($participants) }} sertifikat telah dibuat. Periksa desain, edit langsung jika ada perbaikan, lalu unduh sertifikat masing-masing peserta.</p>
    </header>

    @if (session('status'))
        <div class="alert-banner alert-banner--success" role="status">
            {{ session('status') }}
        </div>
    @endif

    @if (isset($errors) && $errors->any())
        <div class="alert-banner alert-banner--error" role="alert">
            <strong>Periksa kembali perubahan Anda:</strong>
            <ul style="margin: 6px 0 0 18px; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $editingIndex = session('editingIndex');
        $totalParticipants = count($participants);
    @endphp

    @foreach ($participants as $index => $participant)
        @php
            $effectiveCertificateData = array_merge(
                $certificateData,
                is_array($participant['overrides'] ?? null) ? $participant['overrides'] : []
            );
            $isEditingThis = $editingIndex !== null && (int) $editingIndex === (int) $index;
        @endphp
        <section class="certificate-card" data-cert-card="{{ $index }}">
            <header class="participant-bar">
                <span class="participant-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div class="participant-info">
                    <h2>
                        {{ $participant['name'] }}
                        @if (!empty($participant['overrides']))
                            <span class="custom-badge">Diedit Khusus</span>
                        @endif
                    </h2>
                    <p>
                        {{ $participant['institution'] ?: 'Sertifikat peserta' }}
                        @if (!empty($participant['certificate_number']))
                            · {{ $participant['certificate_number'] }}
                        @endif
                    </p>
                </div>
            </header>
            <div class="certificate certificate--{{ $effectiveCertificateData['template'] }} {{ !empty($templateBackground) ? 'certificate--custom' : '' }}">
                @if (!empty($templateBackground))
                    <img class="certificate-bg" src="{{ $templateBackground }}" alt="Template Sertifikat">
                @endif
                <div class="certificate-inner">
                    @include('certificates.partials.certificate-content', [
                        'participant' => $participant,
                        'certificateData' => $effectiveCertificateData,
                        'signatureImage' => $signatureImage,
                        'signerQrImage' => $signerQrImage ?? ($participant['signer_qr_image'] ?? null),
                        'logoImages' => $logoImages ?? [],
                    ])
                </div>
            </div>

            <div class="card-actions">
                <a class="download-button" href="{{ route('certificates.download', $index) }}">
                    <svg class="download-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M12 3v11m0 0 4-4m-4 4-4-4M5 17v3h14v-3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Unduh sertifikat PDF
                </a>

                <button type="button"
                        class="edit-button"
                        data-toggle-edit="{{ $index }}">
                    Edit Sertifikat
                </button>
            </div>

            <div class="edit-panel {{ $isEditingThis ? '' : 'is-hidden' }}" id="edit-panel-{{ $index }}">
                <h3>Edit Data Sertifikat — {{ $participant['name'] }}</h3>
                <p class="edit-panel-sub">
                    Ubah teks secara langsung. Jika terdapat lebih dari 1 sertifikat, Anda dapat memilih untuk menerapkan perubahan ke semua sertifikat atau hanya sertifikat ini.
                </p>

                <form method="POST"
                      action="{{ route('participants.preview.update', $index) }}"
                      class="preview-edit-form"
                      data-participant-name="{{ $participant['name'] }}"
                      data-total-participants="{{ $totalParticipants }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="apply_to_all" value="0" data-apply-to-all>

                    <div class="edit-grid">
                        <div class="edit-field">
                            <label>Nama Peserta (khusus sertifikat ini)</label>
                            <input type="text"
                                   name="recipient_name"
                                   value="{{ $isEditingThis ? old('recipient_name', $participant['name']) : $participant['name'] }}"
                                   required>
                        </div>

                        <div class="edit-field">
                            <label>Asal Instansi</label>
                            <input type="text"
                                   name="institution"
                                   value="{{ $isEditingThis ? old('institution', $participant['institution'] ?? '') : ($participant['institution'] ?? '') }}"
                                   data-shared-field
                                   data-original="{{ $participant['institution'] ?? '' }}">
                        </div>

                        <div class="edit-field">
                            <label>Nomor Sertifikat</label>
                            <input type="text"
                                   name="certificate_number"
                                   value="{{ $isEditingThis ? old('certificate_number', $participant['certificate_number'] ?? '') : ($participant['certificate_number'] ?? '') }}"
                                   data-number-field
                                   data-original="{{ $participant['certificate_number'] ?? '' }}"
                                   required>
                        </div>

                        <div class="edit-field">
                            <label>Nama Organisasi</label>
                            <input type="text"
                                   name="organization_name"
                                   value="{{ $isEditingThis ? old('organization_name', $effectiveCertificateData['organization_name'] ?? '') : ($effectiveCertificateData['organization_name'] ?? '') }}"
                                   data-shared-field
                                   data-original="{{ $effectiveCertificateData['organization_name'] ?? '' }}">
                        </div>

                        <div class="edit-field">
                            <label>Nama Kegiatan</label>
                            <input type="text"
                                   name="event_name"
                                   value="{{ $isEditingThis ? old('event_name', $effectiveCertificateData['event_name'] ?? '') : ($effectiveCertificateData['event_name'] ?? '') }}"
                                   data-shared-field
                                   data-original="{{ $effectiveCertificateData['event_name'] ?? '' }}">
                        </div>

                        <div class="edit-field">
                            <label>Tanggal Kegiatan</label>
                            <input type="date"
                                   name="event_date"
                                   value="{{ $isEditingThis ? old('event_date', $effectiveCertificateData['event_date'] ?? '') : ($effectiveCertificateData['event_date'] ?? '') }}"
                                   data-shared-field
                                   data-original="{{ $effectiveCertificateData['event_date'] ?? '' }}">
                        </div>

                        <div class="edit-field">
                            <label>Nama Penandatangan</label>
                            <input type="text"
                                   name="signer_name"
                                   value="{{ $isEditingThis ? old('signer_name', $effectiveCertificateData['signer_name'] ?? '') : ($effectiveCertificateData['signer_name'] ?? '') }}"
                                   data-shared-field
                                   data-original="{{ $effectiveCertificateData['signer_name'] ?? '' }}">
                        </div>

                        <div class="edit-field">
                            <label>Jabatan Penandatangan</label>
                            <input type="text"
                                   name="signer_position"
                                   value="{{ $isEditingThis ? old('signer_position', $effectiveCertificateData['signer_position'] ?? '') : ($effectiveCertificateData['signer_position'] ?? '') }}"
                                   data-shared-field
                                   data-original="{{ $effectiveCertificateData['signer_position'] ?? '' }}">
                        </div>

                        <div class="edit-field edit-field--full">
                            <label>Deskripsi Kegiatan</label>
                            <textarea name="description"
                                      data-shared-field
                                      data-original="{{ $effectiveCertificateData['description'] ?? '' }}">{{ $isEditingThis ? old('description', $effectiveCertificateData['description'] ?? '') : ($effectiveCertificateData['description'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="edit-panel-actions">
                        <button type="button" class="edit-button" data-close-edit="{{ $index }}">Batal</button>
                        <button type="submit" class="download-button" style="margin-top:0;">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </section>
    @endforeach

    <div class="actions">
        <a class="back-button" href="{{ route('certificates.create', $certificateData['template']) }}">
            ← Kembali.
        </a>
    </div>
</main>

<div class="scope-modal-backdrop" id="scopeModalBackdrop" role="dialog" aria-modal="true" aria-labelledby="scopeModalTitle">
    <div class="scope-modal">
        <h3 id="scopeModalTitle">Ganti di sertifikat lain juga?</h3>
        <p id="scopeModalDesc">
            Anda mengubah data kegiatan, instansi, penandatangan, atau kode nomor sertifikat. Pilih apakah perubahan ini ingin diterapkan ke semua sertifikat dalam batch ini atau hanya sertifikat ini saja.
        </p>
        <div class="scope-modal-actions">
            <button type="button" class="scope-btn scope-btn--all" id="scopeConfirmAll">
                Ganti Semua Sertifikat
            </button>
            <button type="button" class="scope-btn scope-btn--single" id="scopeConfirmSingle">
                Jangan Ganti (Hanya Sertifikat Ini)
            </button>
            <button type="button" class="scope-btn scope-btn--cancel" id="scopeCancelBtn">
                Kembali Mengedit
            </button>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-toggle-edit]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const idx = btn.getAttribute('data-toggle-edit');
            const panel = document.getElementById('edit-panel-' + idx);
            if (!panel) return;
            panel.classList.toggle('is-hidden');
        });
    });

    document.querySelectorAll('[data-close-edit]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const idx = btn.getAttribute('data-close-edit');
            const panel = document.getElementById('edit-panel-' + idx);
            if (panel) panel.classList.add('is-hidden');
        });
    });

    const backdrop = document.getElementById('scopeModalBackdrop');
    const scopeConfirmAll = document.getElementById('scopeConfirmAll');
    const scopeConfirmSingle = document.getElementById('scopeConfirmSingle');
    const scopeCancelBtn = document.getElementById('scopeCancelBtn');
    const scopeModalDesc = document.getElementById('scopeModalDesc');
    let pendingForm = null;

    function numberSuffix(val) {
        const idx = val.indexOf('/');
        return idx >= 0 ? val.slice(idx + 1) : '';
    }

    document.querySelectorAll('.preview-edit-form').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.confirmed === '1') {
                return;
            }

            const total = parseInt(form.dataset.totalParticipants || '1', 10);
            if (total <= 1) {
                return;
            }

            let sharedChanged = false;
            form.querySelectorAll('[data-shared-field]').forEach((el) => {
                if ((el.value || '').trim() !== (el.dataset.original || '').trim()) {
                    sharedChanged = true;
                }
            });

            const numField = form.querySelector('[data-number-field]');
            if (numField) {
                const origSuffix = numberSuffix((numField.dataset.original || '').trim());
                const newSuffix = numberSuffix((numField.value || '').trim());
                if (origSuffix !== newSuffix && newSuffix !== '') {
                    sharedChanged = true;
                }
            }

            if (!sharedChanged) {
                return;
            }

            event.preventDefault();
            pendingForm = form;
            const participantName = form.dataset.participantName || 'peserta ini';
            scopeModalDesc.textContent =
                `Apakah Anda ingin mengganti/edit data ini di ${total - 1} sertifikat lainnya juga? Jika memilih "Jangan Ganti", perubahan hanya berlaku untuk sertifikat milik ${participantName}.`;
            backdrop.classList.add('is-open');
        });
    });

    function submitPending(applyAll) {
        if (!pendingForm) return;
        const hiddenInput = pendingForm.querySelector('[data-apply-to-all]');
        if (hiddenInput) {
            hiddenInput.value = applyAll ? '1' : '0';
        }
        pendingForm.dataset.confirmed = '1';
        backdrop.classList.remove('is-open');
        pendingForm.submit();
    }

    scopeConfirmAll.addEventListener('click', () => submitPending(true));
    scopeConfirmSingle.addEventListener('click', () => submitPending(false));
    scopeCancelBtn.addEventListener('click', () => {
        backdrop.classList.remove('is-open');
        pendingForm = null;
    });
</script>
</body>
</html>
