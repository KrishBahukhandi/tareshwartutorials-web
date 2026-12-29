@section('outline')
    <ol>
        <li><a href="#section-1">Electric fields and circuits</a></li>
        <li><a href="#section-2">Magnetic fields and force</a></li>
        <li><a href="#section-3">Induction, transformers and waves</a></li>
        <li><a href="#section-4">Electric flux, capacitors and network reasoning</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · Electrostatics, current electricity, magnetic effects, induction, alternating current and electromagnetic waves. This broad guide spans Units I–V.</p>

@verbatim
<section id="section-1">
    <h2>Electric fields and circuits</h2>
    <p>Coulomb’s law gives the magnitude of the force between point charges as k|q₁q₂|/r², with k ≈ 9.0 × 10⁹ N·m²/C² in vacuum. Superpose vector fields using E = F/q for a small positive test charge. Electric potential is energy per unit charge. A capacitor stores equal and opposite charges, with capacitance C = |q|/|V|.</p><p>Steady current I is charge transfer per unit time. For an ohmic resistor at constant temperature V = IR, and power P = IV. Resistances add in series. For parallel branches, reciprocals add. A 6 Ω resistor in parallel with a 3 Ω resistor gives 2 Ω. A 12 V supply across both branches drives 2 A and 4 A, for 6 A total.</p>
</section>

<section id="section-2">
    <h2>Magnetic fields and force</h2>
    <p>A moving charge in a magnetic field experiences F = q(v × B), of magnitude |q|vB sin θ. Reverse the right-hand-rule direction for a negative charge. The force is perpendicular to motion and changes direction without changing speed in a magnetic-only field. With perpendicular entry the orbit radius is mv/(|q|B). A straight wire of length L in a uniform field experiences force magnitude BIL sin θ.</p><p>The field around a long straight wire has concentric circular field lines and magnitude μ₀I/(2πr). A compass near a current-carrying wire responds to the vector sum of that magnetic field and Earth’s field.</p>
</section>

<section id="section-3">
    <h2>Induction, transformers and waves</h2>
    <p>For a uniform field through a flat coil of N turns, Φ = BA cos θ per turn, where θ is the angle to the coil normal. Faraday’s law is ε = −N dΦ/dt. Lenz’s rule interprets the minus sign. The induced current creates a field opposing the change in flux. If the flux per turn of a 40-turn coil rises by 0.006 Wb in 0.10 s, the average emf magnitude is 2.4 V.</p><p>Changing current in one transformer coil induces an emf in the other. For an ideal transformer with alternating input, V<sub>s</sub>/V<sub>p</sub> = N<sub>s</sub>/N<sub>p</sub>. Electromagnetic waves consist of transverse electric and magnetic fields. In vacuum they travel at c and satisfy c = fλ. Radio waves and visible light differ in frequency but share this description.</p>
</section>

<section id="section-4">
    <h2>Electric flux, capacitors and network reasoning</h2>
    <p>A closed surface has net electric flux q<sub>enc</sub>/ε₀. Use Gauss’s law to solve for a local electric field only when symmetry lets you simplify the surface integral. For a long uniformly charged wire, a coaxial cylinder makes E constant on its curved side and flux through the caps zero. The resulting E is proportional to 1/r, unlike the 1/r² for a point charge.</p><p><strong>Capacitor example.</strong> A 4 μF capacitor at 12 V has charge 48 μC and energy ½CV² = 288 μJ. If disconnected and its capacitance doubles, Q stays 48 μC, V falls to 6 V and energy falls to 144 μJ. If connected to the source, V stays 12 V and the source supplies additional charge.</p><p><strong>Network example.</strong> A source of 12 V with 1 Ω internal resistance drives a 5 Ω load. The loop rule gives 12 = I(6), so I = 2 A. Terminal voltage across the load is 10 V. In a time-varying circuit, distinguish instantaneous values from RMS. An ideal transformer with turns ratio 4:1 taking 240 V RMS supplies 60 V RMS, with current ratio reversed.</p><p>Use the same boundary logic for induction. In a uniform field of 0.20 T, a perpendicular loop reducing its area from 0.03 to 0.01 m² in 0.10 s changes flux magnitude by 0.004 Wb, giving average emf magnitude 0.04 V. Lenz’s law fixes the direction that opposes the decrease.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Find the field magnitude 0.20 m from a +2 nC point charge in vacuum.</li><li>A +2 μC charge moves at 100 m/s perpendicular to a 0.5 T field. Find the magnetic force magnitude.</li><li>An ideal transformer has 800 primary and 200 secondary turns. Find secondary voltage for 24 V AC input.</li></ol><p><strong>Answers.</strong> (1) kq/r² = 450 N/C. (2) qvB = 1.0 × 10⁻⁴ N. (3) 24 × 200/800 = 6 V.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
