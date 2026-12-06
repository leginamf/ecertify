<div class="certificate-layout">
    <div class="certificate-corner certificate-corner--top-left"></div>
    <div class="certificate-corner certificate-corner--top-right"></div>
    <div class="certificate-corner certificate-corner--bottom-left"></div>
    <div class="certificate-corner certificate-corner--bottom-right"></div>

    @php
        $resolvedLogos = array_values(array_filter($logoImages ?? []));
    @endphp

    <div class="certificate-header-zone">
        <div class="certificate-header-top">
            @if (count($resolvedLogos) > 0)
                <div class="certificate-logos certificate-logos--count-{{ count($resolvedLogos) }}">
                    @foreach ($resolvedLogos as $logoSrc)
                        <span class="certificate-logo-item">
                            <img src="{{ $logoSrc }}" alt="Logo Instansi">
                        </span>
                    @endforeach
                </div>
            @endif

            <div class="certificate-brand">
                @if (count($resolvedLogos) === 0)
                    <span class="certificate-brand-mark">C</span>
                @endif
                <span>{{ $certificateData['organization_name'] ?: 'CERTIFY' }}</span>
            </div>

            <p class="certificate-eyebrow">SERTIFIKAT PENGHARGAAN</p>
            @if (!empty($participant['certificate_number']))
                <p class="certificate-number">Nomor: {{ $participant['certificate_number'] }}</p>
            @endif
            <h2 class="certificate-title">{{ $certificateData['event_name'] ?: 'Sertifikat Partisipasi' }}</h2>
        </div>
    </div>

    <div class="certificate-name-zone">
        <p class="certificate-presented">Dengan bangga diberikan kepada</p>
        <h3 class="participant-name">{{ $participant['name'] }}</h3>
    </div>
    <div class="certificate-divider"><span></span></div>

    <div class="certificate-details">
        @if (!empty($participant['institution']))
            <p class="participant-institution">{{ $participant['institution'] }}</p>
        @endif

        <p class="event-description">{{ $certificateData['description'] ?: 'Atas partisipasi dan kontribusi yang diberikan dalam kegiatan ini.' }}</p>
    </div>

    <div class="certificate-footer">
        <div class="certificate-signature">
            <div class="signature-top">
                <div class="signature-top-inner">
                    @if (!empty($certificateData['event_date']))
                        <span class="footer-value signature-date">
                            {{ \Illuminate\Support\Carbon::parse($certificateData['event_date'])->translatedFormat('d F Y') }}
                        </span>
                    @endif

                    @if (!empty($signatureImage))
                        <img class="signature" src="{{ $signatureImage }}" alt="Tanda Tangan">
                    @else
                        <div class="signature-placeholder"></div>
                    @endif
                </div>
            </div>

            <span class="signature-line"></span>
            <div class="signer-meta">
                <span class="signer-name">{{ $certificateData['signer_name'] ?: 'Penanggung Jawab' }}</span>
                @if (!empty($certificateData['signer_position']))
                    <span class="signer-position">{{ $certificateData['signer_position'] }}</span>
                @endif
            </div>
        </div>

        <div class="certificate-qr-area">
            @php
                $qrCode = $signerQrImage ?? ($participant['signer_qr_image'] ?? null);
            @endphp

            @if ($qrCode)
                <div class="qr-top">
                    <div class="qr-top-inner">
                        <div class="qr-wrapper">
                            <span class="qr-scan-text">SCAN</span>
                            <img class="signer-qr" src="{{ $qrCode }}" alt="QR Code Verifikasi">
                        </div>
                    </div>
                </div>
                <span class="footer-label qr-caption">VERIFIKASI SERTIFIKAT</span>
            @endif
        </div>
    </div>
</div>
