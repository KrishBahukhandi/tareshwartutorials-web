@section('outline')
    <ol>
        <li><a href="#section-1">Alternating voltage and current</a></li>
        <li><a href="#section-2">Resistors, inductors and capacitors</a></li>
        <li><a href="#section-3">Series LCR impedance and resonance</a></li>
        <li><a href="#section-4">Real power and wattless current</a></li>
        <li><a href="#section-5">AC generators and transformers</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Unit IV, Chapter 7. Notes, worked examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Alternating voltage and current</h2>
    <p>An alternating current reverses direction periodically. For a sinusoidal source, write v = V<sub>0</sub> sin ωt and i = I<sub>0</sub> sin(ωt − φ), where the subscript zero denotes a peak magnitude. Frequency <em>f</em> is the number of cycles per second, T = 1/f and ω = 2πf. A positive φ in this convention means current lags the voltage.</p>
    <p>The average current over a full sinusoidal cycle is zero because the two half-cycles cancel algebraically. The root-mean-square value is I<sub>rms</sub> = √⟨i²⟩ = I<sub>0</sub>/√2 for a sine wave. It is the DC current that would heat the same resistor at the same average rate. V<sub>rms</sub> = V<sub>0</sub>/√2 for a sinusoidal voltage. The factor √2 depends on the waveform.</p>
    <p><strong>Worked example.</strong> A sine-wave voltage of 34 V peak at 50 Hz has an rms value of about 24 V and a period of 0.020 s. Across a 12 Ω ideal resistor it gives I<sub>rms</sub> ≈ 2.0 A and P ≈ 48 W.</p>
</section>

<section id="section-2">
    <h2>Resistors, inductors and capacitors</h2>
    <p>A phasor records the amplitude and phase of a sinusoid at one frequency. Use current as the reference in a series circuit because the same current passes through every element. Draw V<sub>R</sub> along the current, V<sub>L</sub> 90° ahead and V<sub>C</sub> 90° behind.</p>
    <table><thead><tr><th>Ideal element</th><th>Opposition in Ω</th><th>Relation of current to voltage</th></tr></thead><tbody>
    <tr><td>Resistor</td><td>Resistance R</td><td>Current and voltage are in phase.</td></tr>
    <tr><td>Inductor</td><td>Inductive reactance X<sub>L</sub> = ωL</td><td>Current lags its voltage by 90°.</td></tr>
    <tr><td>Capacitor</td><td>Capacitive reactance X<sub>C</sub> = 1/(ωC)</td><td>Current leads its voltage by 90°.</td></tr>
    </tbody></table>
    <p>Increasing frequency makes inductive reactance larger and capacitive reactance smaller. Phasor lengths can all be peak values or all rms values. Mixing the two changes their scale and gives incorrect sums.</p>
</section>

<section id="section-3">
    <h2>Series LCR impedance and resonance</h2>
    <p>The resistor voltage lies on the horizontal phasor axis. The inductor and capacitor voltages point in opposite vertical directions, giving a net V<sub>L</sub> − V<sub>C</sub>. Dividing the right triangle of voltages by the current gives Z = √[R² + (X<sub>L</sub> − X<sub>C</sub>)²], where Z is impedance in ohms. For R &gt; 0, tan φ = (X<sub>L</sub> − X<sub>C</sub>)/R. The rms current is V<sub>rms</sub>/Z.</p>
    <p>At series resonance, X<sub>L</sub> = X<sub>C</sub>. Hence ω<sub>0</sub> = 1/√(LC), Z = R and current is greatest for a fixed source voltage. The individual voltages across L and C can be large but cancel as phasors. Below resonance the circuit is capacitive, with current leading. Above resonance it is inductive, with current lagging.</p>
    <p><strong>Worked example.</strong> For R = 30 Ω, X<sub>L</sub> = 50 Ω and X<sub>C</sub> = 10 Ω, the net reactance is +40 Ω, Z = 50 Ω and current lags. A 25 V rms supply gives 0.50 A rms. The voltage phasors are 15 V horizontal, 25 V up and 5 V down, so the supply magnitude is √(15² + 20²) = 25 V.</p>
</section>

<section id="section-4">
    <h2>Real power and wattless current</h2>
    <p>In a sinusoidal circuit the average power is P = V<sub>rms</sub>I<sub>rms</sub> cos φ. The factor cos φ is the power factor. A simple series LCR circuit has cos φ = R/Z, so its average power also equals I<sub>rms</sub>²R. This result follows by averaging the instantaneous product of voltage and current over one cycle. Only the current component in phase with the supply voltage contributes to the average transfer of energy.</p>
    <p>For a pure ideal inductor or capacitor, the phase difference has magnitude 90°, giving zero average power even while current flows. Such current is called wattless current. Energy is temporarily stored in the magnetic or electric field and returned to the source during the cycle. At series resonance the power factor is 1.</p>
    <p><strong>Worked example.</strong> The circuit in the previous section has power factor 30/50 = 0.60. It takes average power 25 × 0.50 × 0.60 = 7.5 W, matching (0.50)² × 30 W.</p>
</section>

<section id="section-5">
    <h2>AC generators and transformers</h2>
    <p>An AC generator converts mechanical energy to electrical energy. For a coil with N turns of area A rotating at angular speed ω in uniform field B, a suitable starting orientation gives linkage NBA cos ωt. Faraday’s law gives ε = NBAω sin ωt. Slip rings connect the rotating coil to the external circuit so that the polarity alternates naturally.</p>
    <p>A transformer uses mutual induction in coils linked by a common core. For an ideal transformer, V<sub>s</sub>/V<sub>p</sub> = N<sub>s</sub>/N<sub>p</sub> and I<sub>s</sub>/I<sub>p</sub> = N<sub>p</sub>/N<sub>s</sub> for the corresponding primary and secondary quantities under load. More secondary turns step up voltage and fewer step it down. For a fixed transmitted power and comparable power factor, higher voltage lowers current and therefore reduces I²R loss in the lines. Real transformers have losses in the windings and core. Steady DC supplies no continuing change of flux.</p>
    <p><strong>Worked example.</strong> A 600-turn primary with 24 V rms feeds a 150-turn secondary. The ideal secondary voltage is 6.0 V rms. If it supplies 2.0 A to a resistive load, the primary draws 0.50 A and the transferred power is 12 W.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>Find the rms current for a sinusoid with peak 5.66 A.</li><li>State which voltage leads the series current in an ideal inductor and by how much.</li><li>For R = 12 Ω, X<sub>L</sub> = 5 Ω and X<sub>C</sub> = 10 Ω, find Z and say whether current leads or lags.</li><li>What are the impedance and power factor at series resonance?</li><li>An ideal step-up transformer has three times as many secondary turns. Compare the voltage and current on the two sides.</li></ol>
    <p><strong>Answers.</strong> (1) 5.66/√2 ≈ 4.00 A. (2) The inductor voltage leads its current by 90°. (3) Z = √(144 + 25) = 13 Ω. The net reactance is capacitive, so current leads. (4) Z = R and cos φ = 1. (5) The secondary voltage is three times the primary voltage and the load component of the primary current is three times the secondary current.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf#page=14">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
