<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>PIPRA Infrastructure Permit — {{ $permit->permit_number }}</title>
    <style>
        @page {
            margin: 28px 36px 36px 36px;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #1e293b;
            font-size: 11px;
            line-height: 1.4;
        }
        .outer-border {
            border: 3px double #0b2e1e;
            padding: 20px;
            position: relative;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
        .uppercase { text-transform: uppercase; }
        .text-forest { color: #0b2e1e; }
        .text-gold { color: #856112; }
        .text-muted { color: #64748b; }
        .title {
            font-size: 15px;
            font-weight: bold;
            color: #0b2e1e;
            letter-spacing: 0.5px;
            margin: 4px 0;
        }
        .subtitle {
            font-size: 10px;
            font-weight: bold;
            color: #64748b;
            letter-spacing: 1px;
        }
        .pill {
            display: inline-block;
            background-color: #0b2e1e;
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 3px 12px;
            border-radius: 12px;
            margin-top: 6px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .meta-table {
            margin: 14px 0;
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
        }
        .meta-table td {
            padding: 6px 10px;
            font-size: 10px;
        }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            color: #0b2e1e;
            border-bottom: 1px solid #0b2e1e;
            padding-bottom: 2px;
            margin-top: 10px;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .data-table td {
            padding: 3px 0;
            font-size: 10px;
            vertical-align: top;
        }
        .data-table .label {
            width: 32%;
            color: #64748b;
            font-weight: bold;
        }
        .conditions-list {
            margin: 4px 0 10px 0;
            padding-left: 18px;
            font-size: 9.5px;
            color: #334155;
        }
        .conditions-list li {
            margin-bottom: 3px;
        }
        .signature-table {
            margin-top: 20px;
            border-top: 1px dashed #cbd5e1;
            padding-top: 10px;
        }
        .seal-box {
            display: inline-block;
            border: 2px solid #0b2e1e;
            padding: 6px 12px;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            color: #0b2e1e;
        }
        .watermark {
            position: absolute;
            top: 40%;
            left: 20%;
            width: 60%;
            text-align: center;
            font-size: 60px;
            font-weight: bold;
            color: rgba(11, 46, 30, 0.04);
            transform: rotate(-30deg);
            z-index: -1;
        }
    </style>
</head>
<body>

<div class="outer-border">
    <div class="watermark">PIPRA STATUTORY PERMIT</div>

    {{-- Official Letterhead --}}
    <div class="text-center">
        <div class="subtitle">PLATEAU STATE GOVERNMENT OF NIGERIA</div>
        <div class="title">PLATEAU STATE INFRASTRUCTURE PROMOTION AND REGULATORY AGENCY</div>
        <div class="text-muted" style="font-size: 9px;">Established under PIPRA Law 2017 · Apex Infrastructure Authority</div>
        <div class="pill">STATUTORY INFRASTRUCTURE REGULATORY PERMIT</div>
    </div>

    {{-- Meta strip --}}
    <table class="meta-table">
        <tr>
            <td style="width: 50%;">
                <span class="text-muted uppercase" style="font-size: 8px;">PERMIT NUMBER:</span><br>
                <strong style="font-size: 12px; color: #0b2e1e; font-family: monospace;">{{ $permit->permit_number }}</strong>
            </td>
            <td style="width: 50%;" class="text-right">
                <span class="text-muted uppercase" style="font-size: 8px;">VERIFICATION CODE:</span><br>
                <strong style="font-size: 10px; font-family: monospace; color: #334155;">{{ $permit->verification_token }}</strong>
            </td>
        </tr>
    </table>

    {{-- Grantee Information --}}
    <div class="section-title">1. Authorised Grantee Corporate Entity</div>
    <table class="data-table">
        <tr>
            <td class="label">Corporate Legal Name:</td>
            <td><strong>{{ $permit->organisation->name }}</strong></td>
        </tr>
        <tr>
            <td class="label">CAC Registration Number:</td>
            <td><strong>{{ $permit->organisation->rc_number ?? '—' }}</strong></td>
        </tr>
        <tr>
            <td class="label">Registered Address:</td>
            <td>{{ $permit->organisation->registered_address ?? 'Plateau State, Nigeria' }}</td>
        </tr>
    </table>

    {{-- Permitted Scope --}}
    <div class="section-title">2. Permitted Infrastructure Scope & Geographic Corridor</div>
    <table class="data-table">
        <tr>
            <td class="label">Regulatory Service:</td>
            <td><strong>{{ $permit->service->name }} ({{ $permit->service->code }})</strong></td>
        </tr>
        <tr>
            <td class="label">Project Title:</td>
            <td>{{ $permit->application->project_title }}</td>
        </tr>
        <tr>
            <td class="label">Local Government Area (LGA):</td>
            <td><strong>{{ $permit->application->lga ?? 'Plateau State' }}</strong></td>
        </tr>
        <tr>
            <td class="label">Site / Corridor Alignment:</td>
            <td>{{ $permit->application->location_address ?? '—' }}</td>
        </tr>
        @if($permit->application->coordinates_lat && $permit->application->coordinates_lng)
        <tr>
            <td class="label">Approved Coordinates:</td>
            <td style="font-family: monospace;">{{ $permit->application->coordinates_lat }}, {{ $permit->application->coordinates_lng }}</td>
        </tr>
        @endif
        @if($permit->application->route_length_meters)
        <tr>
            <td class="label">Approved Linear Distance:</td>
            <td><strong>{{ number_format($permit->application->route_length_meters, 2) }} Metres</strong></td>
        </tr>
        @endif
    </table>

    {{-- Validity Dates --}}
    <div class="section-title">3. Validity Period & Statutory Tenure</div>
    <table class="data-table">
        <tr>
            <td class="label">Date of Issuance:</td>
            <td><strong>{{ $permit->issue_date->format('d F Y') }}</strong></td>
            <td class="label" style="text-align: right; width: 25%;">Expiration Date:</td>
            <td style="width: 25%; text-align: right;"><strong>{{ $permit->expiry_date->format('d F Y') }}</strong></td>
        </tr>
        <tr>
            <td class="label">Permit Status:</td>
            <td style="color: #0b2e1e; font-weight: bold;">ACTIVE / AUTHORISED</td>
            <td class="label" style="text-align: right;">Related File Ref:</td>
            <td style="text-align: right; font-family: monospace;">{{ $permit->application->reference_number }}</td>
        </tr>
    </table>

    {{-- Conditions --}}
    <div class="section-title">4. Mandatory Statutory Conditions of Grant</div>
    <ol class="conditions-list">
        @foreach($permit->conditions ?? [] as $condition)
            <li>{{ $condition }}</li>
        @endforeach
    </ol>

    {{-- Sign-off & Verification Footer --}}
    <table class="signature-table">
        <tr>
            <td style="width: 45%; vertical-align: top;">
                <div class="seal-box">
                    PIPRA OFFICIAL ELECTRONIC SEAL<br>
                    <span style="font-size: 7.5px; font-weight: normal; color: #475569;">VERIFIED UNDER STATE LAW 2017</span>
                </div>
                <div style="font-size: 8px; color: #64748b; margin-top: 6px;">
                    Verify Online: {{ route('verify.permit') }}?code={{ $permit->permit_number }}
                </div>
            </td>
            <td style="width: 55%; text-align: right; vertical-align: top;">
                <div style="font-size: 11px; font-weight: bold; color: #0b2e1e;">
                    {{ $permit->issuer->name }}
                </div>
                <div style="font-size: 9px; color: #475569;">
                    {{ $permit->issuer->designation ?? 'Director-General / Executive Director' }}
                </div>
                <div style="font-size: 8.5px; color: #64748b; margin-top: 2px;">
                    Plateau State Infrastructure Promotion and Regulatory Agency
                </div>
            </td>
        </tr>
    </table>
</div>

</body>
</html>
