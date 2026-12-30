@section('outline')
    <ol>
        <li><a href="#section-1">Magnetic field and the force on a charge</a></li>
        <li><a href="#section-2">Biot–Savart law and the circular loop</a></li>
        <li><a href="#section-3">Ampère’s law and the straight solenoid</a></li>
        <li><a href="#section-4">Forces on wires and torque on a current loop</a></li>
        <li><a href="#section-5">Galvanometer sensitivity and meter conversions</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Chapter 4. Notes, solved examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Magnetic field and the force on a charge</h2>
    <p>Oersted’s compass observation showed that an electric current creates a magnetic field around a wire. Reversing the current reverses the deflection due to the wire’s field. Around a long straight wire, the field lines are circles centred on the wire. Point your right thumb along the conventional current and curl the fingers to find the direction. The magnetic field <strong>B</strong> is measured in tesla, with 1 T = 1 N/(A m).</p>
    <p>In electric and magnetic fields the total force is <strong>F</strong> = q(<strong>E</strong> + <strong>v</strong> × <strong>B</strong>). The magnetic part has magnitude |q|vB sin θ. Apply the right-hand rule to the cross product and reverse the result for a negative charge. Since magnetic force is perpendicular to velocity, it changes direction of motion at constant speed in a purely magnetic field. When <strong>v</strong> is perpendicular to a uniform <strong>B</strong>, equate |q|vB to mv²/r to get r = mv/(|q|B) and period T = 2πm/(|q|B) for nonrelativistic motion. A component of velocity parallel to <strong>B</strong> adds a steady motion along the field, giving a helix.</p>
    <p><strong>Worked example.</strong> A positive charge of 2.0 μC moves east at 3.0 × 10<sup>3</sup> m/s through a field of 0.20 T directed north. The magnetic force is 1.2 × 10<sup>−3</sup> N upward. A uniform electric field of 600 V/m directed downward would cancel it at that speed.</p>
</section>

<section id="section-2">
    <h2>Biot–Savart law and the circular loop</h2>
    <p>A small current element contributes d<strong>B</strong> = (μ₀/4π)I(d<strong>ℓ</strong> × r̂)/r². The vector r̂ points from the element to the observation point, and d<strong>ℓ</strong> follows the current. Add the contributions of all elements. They are perpendicular to both d<strong>ℓ</strong> and r̂. For a circular loop of radius R, all elements have the same distance √(R²+x²) from a point at distance x along its axis. By symmetry the nonaxial components cancel. The factor projecting d<strong>B</strong> onto the axis is R/√(R²+x²). Integrating dℓ around the circle gives 2πR, yielding B<sub>axis</sub> = μ₀IR²/[2(R²+x²)<sup>3/2</sup>]. Multiply by N for N closely wound identical turns. At the centre B = μ₀NI/(2R).</p>
    <p><strong>Worked example.</strong> For 20 turns of radius 0.10 m carrying 0.50 A, the centre field is about 6.28 × 10<sup>−5</sup> T. A current anticlockwise to an observer makes the axial field at the centre point towards that observer.</p>
</section>

<section id="section-3">
    <h2>Ampère’s law and the straight solenoid</h2>
    <p>In magnetostatics, ∮<strong>B</strong> · d<strong>ℓ</strong> = μ₀I<sub>enc</sub>, where the enclosed current is the net signed current through a surface bounded by the integration loop. Use the right-hand rule to relate the positive integration sense and surface normal. For an infinitely long straight wire, a circle of radius r centred on the wire has constant B tangent to the circle. Then B(2πr) = μ₀I and B = μ₀I/(2πr). Doubling the distance from the wire halves the field magnitude.</p>
    <p>A long straight solenoid has many turns carrying current in the same sense. Their fields reinforce inside, producing an approximately uniform axial field away from the ends. The external field is much weaker for an ideal long solenoid, and the field near the ends bends towards the axis or away from it. The straight solenoid is studied qualitatively in this chapter’s syllabus. Use the curl of your right fingers to follow the turns and the thumb to identify the interior field direction.</p>
</section>

<section id="section-4">
    <h2>Forces on wires and torque on a current loop</h2>
    <p>For a straight segment in a uniform field, <strong>F</strong> = I<strong>ℓ</strong> × <strong>B</strong>; <strong>ℓ</strong> points along the current. The force magnitude is IℓB sin θ. For long parallel wires a distance d apart, use the field of wire 1 at wire 2 to get F/ℓ = μ₀I₁I₂/(2πd). Currents in the same direction attract; currents in opposite directions repel. The textbook force-based description of the ampere uses two long parallel wires one metre apart in vacuum. A current of one ampere in each corresponds to approximately 2 × 10<sup>−7</sup> N/m between them. The modern SI defines the ampere by fixing the elementary charge.</p>
    <p>A flat current loop with N turns of area A has magnetic moment <strong>m</strong> of magnitude NIA. Its direction is the right-hand normal to the loop. The net force on the loop in a uniform field is zero but opposing forces on its sides give torque <strong>τ</strong> = <strong>m</strong> × <strong>B</strong>. The magnitude is NIAB sin θ, with θ measured from the normal. The torque is greatest when the plane of the loop is parallel to the field.</p>
</section>

<section id="section-5">
    <h2>Galvanometer sensitivity and meter conversions</h2>
    <p>A moving coil galvanometer has a coil in a radial magnetic field. Its geometry keeps the magnetic torque at NIAB for a current I throughout the useful range. A suspension or spring supplies restoring torque κφ at angle φ. Balance gives φ/I = NBA/κ, the <strong>current sensitivity</strong>. A bigger B or coil area increases sensitivity for otherwise equal parameters. The radial field makes the scale linear because the torque stays proportional to I.</p>
    <table><thead><tr><th scope="col">Instrument</th><th scope="col">Resistor placement</th><th scope="col">Range formula</th></tr></thead><tbody>
    <tr><td>Ammeter</td><td>A small shunt S in parallel with the galvanometer. Use the ammeter in series with the circuit.</td><td>S = I<sub>g</sub>G/(I−I<sub>g</sub>).</td></tr>
    <tr><td>Voltmeter</td><td>A large resistance R in series with the galvanometer. Connect the voltmeter across the measured terminals.</td><td>R = V/I<sub>g</sub> − G.</td></tr>
    </tbody></table>
    <p>Here G is the galvanometer resistance and I<sub>g</sub> its full-scale current. From equal branch voltages in the ammeter, I<sub>g</sub>G = (I−I<sub>g</sub>)S. For the voltmeter, V = I<sub>g</sub>(G+R) at full scale. For G = 50 Ω and I<sub>g</sub> = 1.0 mA, a 5.0 V range needs 4,950 Ω in series. A 0.10 A range needs a shunt of about 0.505 Ω.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <h3>1. A charge moves parallel to a uniform magnetic field. What is its magnetic force?</h3><p>Zero because the vectors are parallel and sin θ is zero. With no other force it keeps its speed and direction.</p>
    <h3>2. How can an electric field change a charge’s speed when a magnetic field alone cannot?</h3><p>Electric force can have a component along the velocity, doing work. The magnetic force always has zero component in the velocity direction.</p>
    <h3>3. Two long parallel wires carry 3.0 A and 5.0 A in opposite directions, 0.10 m apart. Find F/ℓ.</h3><p>Using μ₀/(2π) ≈ 2.0 × 10<sup>−7</sup> N/A², F/ℓ = (2.0 × 10<sup>−7</sup>)(3.0)(5.0)/0.10 = 3.0 × 10<sup>−5</sup> N/m. They repel.</p>
    <h3>4. Why should a voltmeter have high internal resistance?</h3><p>A high resistance draws little current across the measured terminals. That keeps the circuit closer to the conditions before the meter was connected.</p>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim
