@section('outline')
    <ol>
        <li><a href="#section-1">Electric potential and equipotential surfaces</a></li>
        <li><a href="#section-2">Potentials of point charges and dipoles</a></li>
        <li><a href="#section-3">Electric potential energy and dipole orientation</a></li>
        <li><a href="#section-4">Conductors, dielectrics and parallel plates</a></li>
        <li><a href="#section-5">Combining capacitors and finding stored energy</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Chapter 2. Notes, solved examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Electric potential and equipotential surfaces</h2>
    <p>Electric potential V at a point is electric potential energy per unit charge. It is a scalar. One volt equals one joule per coulomb. Moving a charge q from A to B changes its potential energy by ΔU = q(V<sub>B</sub> − V<sub>A</sub>). The electric field does work W<sub>field</sub> = −ΔU. An external agent moving the charge slowly against the field does work +ΔU when the kinetic energy is unchanged. In a uniform field, ΔV = −<strong>E</strong> · Δ<strong>r</strong>. In one dimension E<sub>x</sub> = −dV/dx, so a steep potential slope means a large field component.</p>
    <p>An equipotential surface joins points at the same potential. The electrostatic field is perpendicular to it wherever the field is nonzero. Any tangential component would change the potential along that surface. Walking along a spherical equipotential around an isolated point charge gives ΔV = 0 despite a nonzero radial field.</p>
    <p><strong>Worked example.</strong> A −3.0 μC charge moves from 20 V to 65 V. Its energy changes by (−3.0 μC)(45 V) = −135 μJ. The field does +135 μJ of work. A positive charge moving between the same points would gain potential energy.</p>
</section>

<section id="section-2">
    <h2>Potentials of point charges and dipoles</h2>
    <p>With zero potential at infinity, a point charge contributes V = kq/r. For many charges add the signed numbers, V = kΣ(q<sub>i</sub>/r<sub>i</sub>). Here each r<sub>i</sub> is the distance from the source to the observation point. Field and potential can vanish at different places. At the midpoint of two equal negative charges the fields cancel, while their potentials add to a negative value.</p>
    <p>The exact potential of a dipole is kq(1/r<sub>+</sub> − 1/r<sub>−</sub>). At distances r much larger than the separation, use V ≈ kp cos θ/r², where θ is the angle between the dipole moment and the direction from its centre to the observation point. Every point on the equatorial plane has r<sub>+</sub> = r<sub>−</sub>, hence V = 0 relative to infinity. The equatorial field generally remains nonzero. On the two sides of the dipole axis, the far-away potentials at equal distance are opposite in sign.</p>
    <p><strong>Worked example.</strong> At P, a +3.0 nC charge is 0.20 m away and a −2.0 nC charge is 0.10 m away. Their potentials are +135 V and −180 V, so V<sub>P</sub> = −45 V. The directions from P to the sources are unnecessary for this potential calculation.</p>
</section>

<section id="section-3">
    <h2>Electric potential energy and dipole orientation</h2>
    <p>For two point charges separated by r, U = kq₁q₂/r with the separated charges at infinity as the zero-energy reference. Count each pair once when assembling several charges. A negative U for opposite charges means that separating the charges to infinity raises the potential energy. For a dipole in a uniform electric field, U = −<strong>p</strong> · <strong>E</strong> = −pE cos θ, with U = 0 at 90°.</p>
    <p><strong>Worked example.</strong> Two charges of +2.0 μC and −4.0 μC are 0.60 m apart. U is (9.0 × 10<sup>9</sup>)(2.0 × 10<sup>−6</sup>)(−4.0 × 10<sup>−6</sup>)/0.60 = −0.12 J. Separating them slowly from this distance to infinity requires +0.12 J of external work. To turn a dipole slowly from alignment to the opposite orientation in a uniform field, the external work is 2pE, the difference between +pE and −pE.</p>
</section>

<section id="section-4">
    <h2>Conductors, dielectrics and parallel plates</h2>
    <p>A conductor permits mobile charges to redistribute. At electrostatic equilibrium an isolated conductor has zero field within its conducting material and a single potential throughout. Excess charge on a conductor with no cavities lies on its exterior surface. At the surface the field is perpendicular, since a tangential field would set mobile charge in motion. Other charges in the material are bound to its atoms or ions. Insulators do not permit comparable charge motion across the material. A dielectric in a field can still polarize as charge centres shift or molecular dipoles partly align. The resulting bound surface charges partly oppose the applied field inside the dielectric.</p>
    <p>Capacitance C = Q/V uses the magnitude of charge on either plate and the potential difference between the plates. The unit is the farad, 1 F = 1 C/V. For two broad plates of area A separated by a small gap d, neglecting edge fields, C₀ = ε₀A/d. One can see this by using E = Q/(ε₀A) between the plates and V = Ed. A dielectric of relative permittivity K filling the whole gap changes the capacitance to KC₀. For given Q its field and voltage are reduced by factor K.</p>
</section>

<section id="section-5">
    <h2>Combining capacitors and finding stored energy</h2>
    <table><thead><tr><th scope="col">Arrangement</th><th scope="col">Common quantity</th><th scope="col">Equivalent capacitance</th></tr></thead><tbody>
    <tr><td>Parallel across the same two terminals</td><td>Voltage V across each.</td><td>C<sub>eq</sub> = C₁ + C₂ + ⋯.</td></tr>
    <tr><td>Series with initially neutral intermediate nodes</td><td>Charge magnitude Q on each.</td><td>1/C<sub>eq</sub> = 1/C₁ + 1/C₂ + ⋯.</td></tr>
    </tbody></table>
    <p>Stored energy can be calculated as U = ½CV² = ½QV = Q²/(2C). Use the form containing the quantity known or held fixed. With the battery connected, V is fixed and inserting a full dielectric increases the capacitor’s stored energy by factor K. For a capacitor isolated after charging, Q is fixed and its energy decreases to U/K. These are the energy formulae for the CBSE theory syllabus.</p>
    <p><strong>Worked example.</strong> Capacitors of 3.0 μF and 6.0 μF in series across 12 V have C<sub>eq</sub> = 2.0 μF and Q = 24 μC. The individual voltages are 8.0 V and 4.0 V. Their total energy is ½(2.0 μF)(12 V)² = 144 μJ. In parallel they would have C<sub>eq</sub> = 9.0 μF and both would have 12 V across them.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <h3>1. Can V equal zero where E has a nonzero magnitude?</h3><p>Yes. At the midpoint of an electric dipole the two potentials cancel and the two field contributions both point towards the negative pole.</p>
    <h3>2. A 4.0 μF capacitor is charged to 10 V and disconnected. What changes when K = 2 fills the gap?</h3><p>Charge stays at 40 μC. Capacitance doubles to 8.0 μF. Voltage falls to Q/C = 5.0 V, and stored energy falls from 200 μJ to 100 μJ.</p>
    <h3>3. Why does the smaller series capacitor have the larger voltage?</h3><p>Each capacitor stores the same charge magnitude in the usual series arrangement. Its voltage is Q/C, which increases as C decreases.</p>
    <h3>4. What work does an electric field do on a charge moved between equal potentials?</h3><p>Zero. W<sub>field</sub> = −qΔV and ΔV = 0, regardless of the route through a static electric field.</p>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim
