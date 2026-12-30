@section('outline')
    <ol>
        <li><a href="#section-1">Displacement current and a charging capacitor</a></li>
        <li><a href="#section-2">Formation and transverse geometry</a></li>
        <li><a href="#section-3">Speed, wavelength and energy transport</a></li>
        <li><a href="#section-4">Bands of the electromagnetic spectrum</a></li>
        <li><a href="#section-5">How to compare regions</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Unit V, Chapter 8. Notes, worked examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Displacement current and a charging capacitor</h2>
    <p>A current in a wire produces a magnetic field. In a circuit charging an ideal capacitor, conducting charge reaches and leaves the plates through wires. No charge crosses the insulating gap. As charge accumulates, the electric field in the gap changes. The changing electric field contributes to the magnetic field, just as the conduction current in the wires does.</p>
    <p>Displacement current expresses this contribution from a change in electric flux Φ<sub>E</sub>. In vacuum, I<sub>d</sub> = ε<sub>0</sub> dΦ<sub>E</sub>/dt. A large but steady electric field gives zero displacement current. In a simple charging parallel-plate capacitor with negligible edge effects, the displacement current through the gap equals the conduction current in the wire, with consistent directions.</p>
    <p><strong>Worked example.</strong> A wire supplies 2.0 mA to the charging plate of such a capacitor at a particular instant. At that instant the displacement current through the gap, taken across the plate area, is 2.0 mA. Once fully charged under DC, the electric field can remain present while both currents fall to zero.</p>
</section>

<section id="section-2">
    <h2>Formation and transverse geometry</h2>
    <p>Accelerating electric charges can emit electromagnetic waves. In a transmitting antenna, oscillating charges produce changing electric and magnetic fields that propagate away from the source. In vacuum a changing electric field can contribute to a magnetic field, and a changing magnetic field can contribute to an electric field. Propagation requires no material medium.</p>
    <p>In a plane electromagnetic wave in vacuum, the electric field <em>E</em> and magnetic field <em>B</em> oscillate perpendicular to each other and to the direction of travel. Both fields reach their peaks and pass through zero together. This orientation makes the wave transverse. The direction of propagation is the direction of the right-hand cross product E × B.</p>
    <p><strong>Direction example.</strong> A wave moves along positive <em>x</em>. If its electric field points along positive <em>y</em> at a given instant, its magnetic field points along positive <em>z</em> at that instant because y × z gives x. A half-cycle later both field directions reverse, while the wave still travels along positive x.</p>
</section>

<section id="section-3">
    <h2>Speed, wavelength and energy transport</h2>
    <p>All electromagnetic waves in vacuum travel at c ≈ 3.00 × 10<sup>8</sup> m/s. The relation c = fλ links frequency and wavelength in vacuum. In a transparent medium use the speed <em>v</em> of the wave in that medium instead of c. On passing from air into glass, the frequency stays fixed by the source, while the speed and wavelength decrease.</p>
    <p>The waves carry energy and momentum across space. Sunlight transfers energy through the near-vacuum between the Sun and Earth. The fields of a given wave share its frequency and wavelength, while the strength of the fields can vary from one wave to another. Frequency determines which part of the spectrum a wave occupies.</p>
    <p><strong>Worked example.</strong> For a 100 MHz radio signal in air, treat the speed as c. The wavelength is (3.00 × 10<sup>8</sup>)/(1.00 × 10<sup>8</sup>) = 3.00 m. Light at 600 nm instead has frequency (3.00 × 10<sup>8</sup>)/(6.00 × 10<sup>−7</sup>) = 5.00 × 10<sup>14</sup> Hz.</p>
</section>

<section id="section-4">
    <h2>Bands of the electromagnetic spectrum</h2>
    <p>Read the table from top to bottom for increasing frequency and decreasing vacuum wavelength. The region boundaries are approximate, and the everyday name of a band often reflects how it is produced or used.</p>
    <table><thead><tr><th>Region</th><th>Example and physical basis</th></tr></thead><tbody>
    <tr><td>Radio waves</td><td>Broadcasting and long-range communications. An antenna can generate and receive oscillating fields.</td></tr>
    <tr><td>Microwaves</td><td>Radar measures reflected signals. Microwave ovens use absorption to heat food.</td></tr>
    <tr><td>Infrared</td><td>Thermal imaging detects infrared emission from warm objects. Remotes can encode commands in infrared pulses.</td></tr>
    <tr><td>Visible light</td><td>Vision, lighting and imaging. The visible range runs approximately from 400 nm at violet to 700 nm at red.</td></tr>
    <tr><td>Ultraviolet</td><td>Some ultraviolet wavelengths support controlled disinfection. UV can make selected substances fluoresce.</td></tr>
    <tr><td>X-rays</td><td>Radiography uses differences in transmission through materials and tissues. Diffraction can reveal crystal structure.</td></tr>
    <tr><td>Gamma rays</td><td>Radioactive nuclear transitions can emit gamma rays. Controlled sources are used in some radiotherapy and equipment sterilisation.</td></tr>
    </tbody></table>
</section>

<section id="section-5">
    <h2>How to compare regions</h2>
    <p>Visible radiation is a narrow part of a continuous spectrum. All seven regions have the same field structure and vacuum speed, even though the frequencies and typical interactions differ. Longer wavelengths suit some communication applications, while shorter wavelengths can reveal finer spatial detail through appropriate instruments.</p>
    <p>Photon energy increases with frequency. Ultraviolet, X-rays and gamma rays occupy progressively higher-frequency parts of the table in the usual school ordering. Some X-ray and gamma-ray frequencies overlap, so their production mechanism can also determine the name. Electron processes often produce X-rays, whereas nuclear transitions often produce gamma rays.</p>
    <p><strong>Worked comparison.</strong> In vacuum a 500 nm visible wave has a shorter wavelength and therefore a higher frequency than a 1000 nm infrared wave. Its frequency is exactly twice the infrared frequency in this comparison. Both propagate at c, so the shorter wave travels the same distance per second while oscillating twice as many times.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>How can a charging capacitor’s gap contribute to the magnetic field if the gap is an insulator?</li><li>Identify the transverse directions of the two fields in a plane electromagnetic wave.</li><li>Find the vacuum wavelength of a 2.0 × 10<sup>9</sup> Hz signal.</li><li>Put infrared, X-rays, microwaves and visible light in order of increasing frequency.</li><li>Which region supports thermal imaging and what does the detector measure?</li></ol>
    <p><strong>Answers.</strong> (1) The changing field in the gap gives changing electric flux and a displacement current. (2) E and B each lie perpendicular to propagation and are perpendicular to each other. (3) λ = c/f = 0.15 m. (4) Microwaves, infrared, visible light, X-rays. (5) Infrared. The detector measures infrared radiation emitted by the object or reflected into the instrument.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf#page=14">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
