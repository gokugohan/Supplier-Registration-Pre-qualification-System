<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CNA Pre-Qualification Report — {{ $tender->reference_number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #333; }
        .header { background: #1e40af; color: white; padding: 16px 20px; margin-bottom: 20px; }
        .header h1 { font-size: 16px; font-weight: bold; }
        .header p { font-size: 10px; opacity: 0.85; margin-top: 4px; }
        .section { margin-bottom: 16px; padding: 0 20px; }
        .section h2 { font-size: 12px; font-weight: bold; color: #1e40af; border-bottom: 1px solid #bfdbfe; padding-bottom: 4px; margin-bottom: 8px; }
        .meta-grid { display: table; width: 100%; margin-bottom: 16px; padding: 0 20px; }
        .meta-item { display: table-cell; padding: 6px 12px; background: #f8fafc; border: 1px solid #e2e8f0; }
        .meta-label { font-size: 9px; color: #6b7280; text-transform: uppercase; }
        .meta-value { font-size: 11px; font-weight: bold; color: #1f2937; margin-top: 2px; }
        table { width: 100%; border-collapse: collapse; font-size: 9px; }
        th { background: #1e40af; color: white; padding: 6px 8px; text-align: left; font-size: 9px; text-transform: uppercase; }
        td { padding: 5px 8px; border-bottom: 1px solid #e5e7eb; vertical-align: middle; }
        tr:nth-child(even) td { background: #f9fafb; }
        .badge { display: inline-block; padding: 2px 6px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .badge-pass { background: #dcfce7; color: #15803d; }
        .badge-fail { background: #fee2e2; color: #b91c1c; }
        .badge-qualified { background: #dbeafe; color: #1d4ed8; }
        .badge-not { background: #fee2e2; color: #b91c1c; }
        .badge-pending { background: #f3f4f6; color: #6b7280; }
        .footer { margin-top: 20px; padding: 12px 20px; background: #f8fafc; border-top: 2px solid #bfdbfe; font-size: 9px; color: #6b7280; }
        .score-pass { color: #15803d; font-weight: bold; }
        .score-fail { color: #b91c1c; font-weight: bold; }
        text-center { text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>CNA Pre-Qualification Report</h1>
        <p>Comissão Nacional de Aprovisionamento &mdash; Timor-Leste</p>
        <p>Generated: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <!-- Tender Details -->
    <div class="section">
        <h2>Tender Information</h2>
        <table>
            <tr>
                <td style="width:15%; font-weight:bold; color:#374151;">Reference</td>
                <td>{{ $tender->reference_number }}</td>
                <td style="width:15%; font-weight:bold; color:#374151;">Category</td>
                <td>{{ ucfirst($tender->category) }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#374151;">Title</td>
                <td colspan="3">{{ $tender->title }}</td>
            </tr>
            <tr>
                <td style="font-weight:bold; color:#374151;">Procuring Entity</td>
                <td>{{ $tender->procuring_entity }}</td>
                <td style="font-weight:bold; color:#374151;">Deadline</td>
                <td>{{ $tender->prequalification_deadline->format('d M Y') }}</td>
            </tr>
            @if($tender->budget_estimate)
            <tr>
                <td style="font-weight:bold; color:#374151;">Budget Estimate</td>
                <td colspan="3">USD {{ number_format($tender->budget_estimate, 0) }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Evaluation Criteria -->
    <div class="section">
        <h2>Evaluation Criteria</h2>
        <table>
            <thead>
                <tr>
                    <th>Criteria</th>
                    <th>Type</th>
                    <th>Max Score</th>
                    <th>Min Pass</th>
                    <th>Mandatory</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tender->evaluationCriteria as $c)
                <tr>
                    <td>{{ $c->name }}</td>
                    <td>{{ $c->criteria_type === 'pass_fail' ? 'Pass/Fail' : 'Scored' }}</td>
                    <td>{{ $c->max_score ?? 'N/A' }}</td>
                    <td>{{ $c->min_pass_score ?? 'N/A' }}</td>
                    <td>{{ $c->is_mandatory ? 'Yes' : 'No' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Results Summary -->
    <div class="section">
        <h2>Pre-Qualification Results ({{ $tender->applications->count() }} Applications)</h2>
        @if($tender->applications->isEmpty())
            <p style="color: #6b7280; padding: 8px 0;">No applications received for this tender.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th style="width:5%">#</th>
                        <th>Supplier</th>
                        <th>NIF</th>
                        <th>Application #</th>
                        <th>Legal</th>
                        <th>Avg Score</th>
                        <th>Evaluators</th>
                        <th>Pre-Qual Result</th>
                        <th>Final Decision</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tender->applications as $i => $app)
                        @php $result = $applicationResults[$app->id] ?? []; @endphp
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $app->supplier->company_name ?? 'N/A' }}</td>
                            <td>{{ $app->supplier->nif_number ?? 'N/A' }}</td>
                            <td>{{ $app->application_number }}</td>
                            <td>
                                @if(isset($result['legal_passed']))
                                    <span class="badge {{ $result['legal_passed'] ? 'badge-pass' : 'badge-fail' }}">
                                        {{ $result['legal_passed'] ? 'PASS' : 'FAIL' }}
                                    </span>
                                @else
                                    <span class="badge badge-pending">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if(isset($result['total_score']))
                                    <span class="{{ $result['total_score'] >= 60 ? 'score-pass' : 'score-fail' }}">
                                        {{ number_format($result['total_score'], 1) }}
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td style="text-align:center;">{{ $result['evaluator_count'] ?? 0 }}</td>
                            <td>
                                @if(isset($result['is_qualified']))
                                    <span class="badge {{ $result['is_qualified'] ? 'badge-pass' : 'badge-fail' }}">
                                        {{ $result['is_qualified'] ? 'PASS' : 'FAIL' }}
                                    </span>
                                @else
                                    <span class="badge badge-pending">PENDING</span>
                                @endif
                            </td>
                            <td>
                                @if($app->final_decision)
                                    <span class="badge {{ $app->final_decision === 'qualified' ? 'badge-qualified' : 'badge-not' }}">
                                        {{ strtoupper($app->final_decision) }}
                                    </span>
                                @else
                                    <span class="badge badge-pending">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="footer">
        <p>This report is confidential and intended for use by CNA procurement officers only.</p>
        <p>{{ config('app.name') }} &bull; {{ now()->format('d M Y H:i') }} &bull; {{ $tender->reference_number }}</p>
    </div>
</body>
</html>
