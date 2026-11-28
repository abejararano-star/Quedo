<fieldset class="legal-consent">
    <legend>Documentos de Quedo</legend>
    <p><a href="{{ route('legal.terms') }}" target="_blank" rel="noopener">Condiciones de uso</a>
        y <a href="{{ route('legal.privacy') }}" target="_blank" rel="noopener">Política de datos</a>.
        Se abren en otra pestaña.</p>
    <input type="hidden" name="legal_version" value="{{ App\Support\LegalConsent::VERSION }}">
    <label class="check-label"><input type="checkbox" name="terms" required> Acepto las condiciones de uso.</label>
    <label class="check-label"><input type="checkbox" name="privacy" required> Autorizo el tratamiento descrito en la política de datos.</label>
</fieldset>
