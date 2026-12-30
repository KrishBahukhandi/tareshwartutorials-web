@section('outline')
    <ol>
        <li><a href="#section-1">Electric charge and Coulomb’s law</a></li>
        <li><a href="#section-2">Electric field, distributions and superposition</a></li>
        <li><a href="#section-3">Fields and torque of an electric dipole</a></li>
        <li><a href="#section-4">Electric flux and Gauss’s law</a></li>
        <li><a href="#section-5">Solving field and flux problems</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Chapter 1. Notes, solved examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Electric charge and Coulomb’s law</h2>
    <p>Electric charge is a signed property. Like charges repel and unlike charges attract. Charge is additive, so the net charge equals the algebraic sum of individual charges. Charge is conserved in an isolated system. Rubbing two initially neutral objects can transfer electrons and leave one positive and one negative, with the two-object total still zero. Ordinary charge transfer comes in multiples of the elementary charge, e = 1.602 × 10<sup>−19</sup> C.</p>
    <p>For stationary point charges separated by distance r in vacuum, Coulomb’s force has magnitude F = k|q₁q₂|/r², where k = 1/(4πε₀) ≈ 9.0 × 10<sup>9</sup> N m²/C². Draw the line joining the charges and determine the direction before adding other forces. The force of charge 1 on charge 2 and the force of charge 2 on charge 1 act in opposite directions on different bodies.</p>
    <p><strong>Worked example.</strong> A +2.0 μC charge lies 0.30 m to the left of a −3.0 μC charge. The force magnitude is (9.0 × 10<sup>9</sup>)(2.0 × 10<sup>−6</sup>)(3.0 × 10<sup>−6</sup>)/(0.30)² = 0.60 N. The positive charge is pulled right and the negative charge is pulled left. At twice the separation each magnitude becomes 0.15 N.</p>
</section>

<section id="section-2">
    <h2>Electric field, distributions and superposition</h2>
    <p>The electric field at a point is the force per unit positive test charge, using a small test charge that leaves the source configuration effectively undisturbed. The force on a particle of charge q is <strong>F</strong> = q<strong>E</strong>. A negative particle is pushed opposite to the field. A point charge produces a radial field of magnitude k|q|/r², outward for q &gt; 0 and inward for q &lt; 0.</p>
    <p>Calculate the individual fields and add their components along common axes. A pair of equal positive charges has zero field at its midpoint. Changing one charge to negative makes both midpoint fields point towards the negative charge. Field lines indicate the local direction through their tangent. They leave positive charge and end on negative charge or at infinity. Two lines cannot cross because the field has a single direction at a point where it has a nonzero magnitude.</p>
    <p>For a continuous charge distribution, split the source into small elements dq and sum their field vectors by integration. Linear density λ = dq/dℓ has units C/m, surface density σ = dq/dA has units C/m², and volume density ρ = dq/dV has units C/m³. For example, a uniformly charged strip of wire of length L has charge λL. Use a signed density when part or all of the source is negative.</p>
</section>

<section id="section-3">
    <h2>Fields and torque of an electric dipole</h2>
    <p>A dipole consists of +q and −q separated by 2a. Its dipole moment <strong>p</strong> has magnitude 2aq and points from negative to positive. On the axis, at distance r &gt; a from the centre on the positive side, subtract kq/(r+a)² from kq/(r−a)². This gives 2kpr/(r²−a²)² along <strong>p</strong>. For r ≫ a this approaches 2kp/r³. On the equatorial line, transverse components cancel and axial components add opposite to <strong>p</strong>. The magnitude is kp/(r²+a²)<sup>3/2</sup>, approaching kp/r³ far from the dipole. The dipole field falls as 1/r³ at large r because the 1/r² contributions of opposite charges nearly cancel.</p>
    <p>In a uniform field the forces +q<strong>E</strong> and −q<strong>E</strong> cancel as a net force but create a couple. Its torque is <strong>τ</strong> = <strong>p</strong> × <strong>E</strong>, with magnitude pE sin θ, where θ is between <strong>p</strong> and <strong>E</strong>. The torque tends to align the dipole with the field. Parallel alignment is stable. A small tilt away from antiparallel alignment increases as the dipole rotates.</p>
</section>

<section id="section-4">
    <h2>Electric flux and Gauss’s law</h2>
    <p>For a uniform field over a flat area, electric flux is Φ = EA cos θ. Here θ is measured from the area normal. A field lying in the surface has zero flux. For a closed surface the normal points outward, so lines entering contribute negatively. Gauss’s law gives ∮<strong>E</strong> · d<strong>A</strong> = Q<sub>enc</sub>/ε₀. The field in the integrand includes every source. Outside charges contribute zero to the total closed-surface flux even when they produce a nonzero field on it.</p>
    <table><thead><tr><th scope="col">Source</th><th scope="col">Gaussian surface and flux</th><th scope="col">Field magnitude</th></tr></thead><tbody>
    <tr><td>Infinite straight line, density λ</td><td>Coaxial cylinder of radius r and length L. Flux E(2πrL) crosses its curved wall.</td><td>|λ|/(2πε₀r).</td></tr>
    <tr><td>Infinite plane, density σ</td><td>Symmetric pillbox of face area A. The two faces give 2EA.</td><td>|σ|/(2ε₀) on either side.</td></tr>
    <tr><td>Uniform thin shell of radius R, charge Q</td><td>Concentric sphere, flux E(4πr²) outside for positive Q.</td><td>k|Q|/r² for r &gt; R and zero for r &lt; R.</td></tr>
    </tbody></table>
    <p>Use symmetry to show that E is constant over the part of the Gaussian surface that supplies flux. A zero enclosed charge alone gives zero total flux. In the spherical shell problem, spherical symmetry is what then forces E = 0 inside.</p>
</section>

<section id="section-5">
    <h2>Solving field and flux problems</h2>
    <ol>
    <li><strong>Find a net field.</strong> Charges +4.0 μC and −4.0 μC are 0.40 m apart. Their midpoint is 0.20 m from each. Each field has magnitude 9.0 × 10<sup>5</sup> N/C there. Since both point towards the negative charge, the result is 1.8 × 10<sup>6</sup> N/C in that direction.</li>
    <li><strong>Choose the right shell region.</strong> A thin spherical shell of radius 0.20 m carries +8.0 nC uniformly. At r = 0.10 m the field is zero. At r = 0.40 m it is (9.0 × 10<sup>9</sup>)(8.0 × 10<sup>−9</sup>)/(0.40)² = 450 N/C outward.</li>
    <li><strong>Use enclosed charge for net flux.</strong> A cube encloses −2.0 nC. Its total outward electric flux is −2.0 × 10<sup>−9</sup>/ε₀ ≈ −226 N m²/C. An external charge or a change in the enclosed charge’s position can alter the flux through each face while leaving the total unchanged.</li>
    </ol>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <h3>1. When can an electric field be zero between two positive charges?</h3><p>Between them the fields are oppositely directed. The cancellation point is where kq₁/r₁² = kq₂/r₂², closer to the smaller charge if they differ.</p>
    <h3>2. Which way does a dipole’s field point on its equator?</h3><p>Opposite to its dipole moment. The contributions perpendicular to the dipole axis cancel, while the surviving components point from the positive end towards the negative end.</p>
    <h3>3. How do the fields of a long line and a large plane compare as distance doubles?</h3><p>The field of an ideal infinite line halves because its cylinder area grows with r. The field of the ideal infinite plane stays the same because the flux crosses two equal-area pillbox caps and neither the flux nor the cap area changes.</p>
    <h3>4. A dipole turns in a uniform field. At what angle is torque greatest?</h3><p>At 90° because sin θ reaches 1. The torque’s magnitude is pE, even though the net electric force is zero.</p>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim
