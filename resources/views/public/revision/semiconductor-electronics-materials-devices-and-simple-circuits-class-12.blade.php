@section('outline')
    <ol>
        <li><a href="#section-1">Energy bands in solids</a></li>
        <li><a href="#section-2">Intrinsic, n-type and p-type material</a></li>
        <li><a href="#section-3">The p–n junction and bias</a></li>
        <li><a href="#section-4">Reading the diode I–V characteristic</a></li>
        <li><a href="#section-5">Half-wave and full-wave rectification</a></li>
        <li><a href="#section-6">Board-style questions with answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">CBSE Class 12 Physics, Chapter 14. The energy-band model is qualitative. The theory continues through intrinsic and extrinsic semiconductors, p–n junctions, diode characteristics and rectification.</p>

@verbatim
<section id="section-1">
    <h2>Energy bands in solids</h2>
    <p>When many atoms form a solid, nearby atomic energy levels spread into bands. The valence band holds electrons involved in bonding. Electrons in the conduction band can move through the solid and carry current. The band gap is the energy interval between the top of the valence band and the bottom of the conduction band.</p>
    <table><thead><tr><th scope="col">Material</th><th scope="col">Qualitative band picture</th></tr></thead><tbody><tr><td>Conductor</td><td>A band is partly occupied or bands overlap. Nearby empty states allow electrons to respond readily to an electric field.</td></tr><tr><td>Semiconductor</td><td>A small gap separates the bands. Thermal energy can promote some electrons into the conduction band.</td></tr><tr><td>Insulator</td><td>A large gap makes thermal excitation to the conduction band very unlikely under ordinary conditions.</td></tr></tbody></table>
    <p>A promoted electron leaves an unoccupied valence-band state called a hole. Neighbouring electrons can fill that vacancy, moving the hole in the opposite direction to the electrons. A hole behaves as a mobile carrier with charge +<em>e</em>.</p>
</section>

<section id="section-2">
    <h2>Intrinsic, n-type and p-type material</h2>
    <p>Intrinsic material is an undoped semiconductor. Each thermal excitation creates a conduction electron and a hole, so the electron and hole concentrations are equal. They recombine continuously too. Raising the temperature usually increases the number of available carriers and the conductivity.</p>
    <p>Doping adds a small, controlled concentration of impurity atoms. A pentavalent atom such as phosphorus in silicon supplies an extra electron. The electron enters the conduction band readily and leaves a fixed positive donor ion. In this n-type semiconductor, electrons are majority carriers and holes are minority carriers.</p>
    <p>A trivalent atom such as boron can accept an electron from a neighbouring bond. The fixed acceptor ion becomes negative and the vacancy supplies a mobile hole. In p-type material, holes are majority carriers and electrons are minority carriers. At equilibrium the semiconductor as a whole is electrically neutral in either case. The type label refers to its mobile majority carrier.</p>
</section>

<section id="section-3">
    <h2>The p–n junction and bias</h2>
    <p>When p-type and n-type regions meet, electrons diffuse from n to p and holes from p to n. Recombination near the junction leaves fixed negative acceptor ions on the p side and positive donor ions on the n side. This region has few mobile carriers and is called the depletion region.</p>
    <p>The exposed ions create an electric field directed from n to p. It drives carriers in directions that oppose their diffusion. At equilibrium the drift and diffusion currents balance, so the junction carries zero net current. The built-in potential associated with the electric field is a barrier to majority carriers.</p>
    <ul><li><strong>Forward bias:</strong> Connect p to the positive terminal and n to the negative terminal. The external field reduces the barrier and narrows the depletion region. Majority carriers can flow across in substantial numbers.</li><li><strong>Reverse bias:</strong> Connect p to the negative terminal and n to the positive terminal. The barrier and depletion width increase. Thermal minority carriers sustain a small reverse current before breakdown.</li></ul>
</section>

<section id="section-4">
    <h2>Reading the diode I–V characteristic</h2>
    <p>Plot diode voltage <em>V</em><sub>D</sub> horizontally and diode current <em>I</em><sub>D</sub> vertically, using p-side voltage relative to n. In the forward quadrant the current starts small and then rises rapidly. The knee of the curve is sometimes approximated as 0.7 V for a silicon diode or 0.3 V for a germanium diode. These figures model a typical operating range. Actual voltage depends on the diode, current and temperature.</p>
    <p>In reverse bias the curve has a small negative current over a range of voltage. At sufficiently large reverse voltage, breakdown causes the reverse current magnitude to grow very quickly. When reading graph scales, check the current units on each branch. Forward current is commonly plotted in mA and reverse current in μA.</p>
    <p>For a simple ideal model a forward conducting diode is a closed switch and a reverse biased diode is an open switch. Use a forward voltage drop only if the problem specifies a non-ideal diode model.</p>
</section>

<section id="section-5">
    <h2>Half-wave and full-wave rectification</h2>
    <p>Rectification uses a diode’s preferred conduction direction to turn alternating input into a unidirectional, pulsating output across a load. In a half-wave circuit one diode conducts during the input half-cycle that forward biases it. In the opposite half-cycle the diode blocks and the ideal output is zero.</p>
    <p>In a centre-tapped full-wave circuit the ends of the secondary are at opposite instantaneous polarities relative to the centre tap. The two diodes take turns conducting and current passes through the shared load in the same direction on both halves. The resulting pulses appear at twice the input frequency.</p>
    <p><strong>Worked example.</strong> For a 50 Hz input, the half-wave waveform has 50 positive pulses each second and a repeat interval of 20 ms. A full-wave waveform has 100 positive pulses each second and a repeat interval of 10 ms. Both outputs still rise and fall. To draw either waveform, use the same time marks as the input and track the load polarity on each half-cycle.</p>
</section>

<section id="section-6">
    <h2>Board-style questions with answers</h2>
    <ol><li><strong>Why does a p-type sample conduct even though it is neutral?</strong> Mobile holes carry charge through the material. The fixed negative acceptor ions balance their charge overall.</li><li><strong>Why does the depletion layer widen under reverse bias?</strong> The applied voltage pulls majority carriers away from the junction, exposing more fixed ions. State both the battery polarity and the width change in a diagram-based answer.</li><li><strong>Which current remains in reverse bias before breakdown?</strong> A small current due to thermally generated minority carriers crossing the depletion layer under the field.</li><li><strong>Sketch three output cycles for a half-wave and a full-wave circuit.</strong> Use the half-wave orientation that passes positive input. Show a zero interval after each passed half-cycle. For full-wave output show consecutive positive arches, including one during every negative input half-cycle.</li></ol>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim
