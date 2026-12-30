@section('outline')
    <ol>
        <li><a href="#section-1">Magnetic flux and why it changes</a></li>
        <li><a href="#section-2">Faraday’s laws and induced current</a></li>
        <li><a href="#section-3">Lenz’s law and direction</a></li>
        <li><a href="#section-4">Motion through a magnetic field</a></li>
        <li><a href="#section-5">Self-inductance and mutual inductance</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Unit IV, Chapter 6. Notes, worked examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Magnetic flux and why it changes</h2>
    <p>Magnetic flux describes the field passing through an oriented surface. For a flat area <em>A</em> in a uniform field <em>B</em>, the flux is Φ = BA cos θ, where θ is measured from the field to the chosen normal. The SI unit is the weber (Wb), equal to T·m². The sign depends on which side is chosen as positive. For a coil of <em>N</em> identical turns in the same field, the flux linkage is NΦ.</p>
    <p>Flux can change when the field changes, the area linked to the field changes, or the coil rotates. A steady flux can be large while the induced emf remains zero. At the instant a rotating coil is face-on to the field, its flux has maximum magnitude and the instantaneous rate of flux change is zero.</p>
    <p><strong>Worked example.</strong> A 0.020 m² coil of 50 turns sits in a 0.30 T field at θ = 60°. The flux per turn is 0.0030 Wb and the linkage is 0.15 Wb-turn. If the field becomes parallel to the coil’s plane, θ = 90° and the flux becomes zero.</p>
</section>

<section id="section-2">
    <h2>Faraday’s laws and induced current</h2>
    <p>A changing flux linkage induces an electromotive force (emf). The instantaneous induced emf is ε = −d(NΦ)/dt, or −N dΦ/dt when the number of turns stays constant and each turn links the same flux. The average emf over an interval is −NΔΦ/Δt. A complete circuit allows induced current. For a simple resistance <em>R</em> and negligible circuit inductance, I = ε/R with a consistent sign convention.</p>
    <ol><li>Choose an area normal and calculate the initial and final signed flux per turn.</li><li>Subtract initial from final, multiply by the number of turns and divide by elapsed time.</li><li>Use the minus sign to find the emf relative to the positive circulation given by the right-hand rule. Find current only when the circuit is closed.</li></ol>
    <p><strong>Worked example.</strong> The flux linkage from the first example falls from 0.15 Wb-turn to zero in 0.050 s. The average emf has magnitude 3.0 V. In a closed 5.0 Ω circuit, the average current has magnitude 0.60 A under the resistive approximation.</p>
</section>

<section id="section-3">
    <h2>Lenz’s law and direction</h2>
    <p>The induced current produces a magnetic effect that opposes the <em>change</em> in flux. A current that opposes an increase in flux may oppose the external field. A current that opposes a decrease in flux may reinforce it.</p>
    <table><thead><tr><th>Change seen from the magnet side</th><th>Induced response in a closed loop</th></tr></thead><tbody>
    <tr><td>A north pole moves closer</td><td>The loop presents a north pole towards the magnet and repels it. Its current is anticlockwise as viewed from that side.</td></tr>
    <tr><td>The same north pole moves away</td><td>The loop presents a south pole towards the magnet and attracts it. The current is clockwise from the same viewpoint.</td></tr>
    <tr><td>The magnet remains still relative to the loop</td><td>With steady flux there is no induced emf and no induced current.</td></tr>
    </tbody></table>
    <p>In the approach case an external force must do work to overcome the repulsion. In the recession case work is done against the attraction. The work supplies the electrical energy converted to heat in the circuit.</p>
</section>

<section id="section-4">
    <h2>Motion through a magnetic field</h2>
    <p>Charges in a conductor moving through a magnetic field experience the magnetic part of the Lorentz force. In the standard perpendicular arrangement, a rod of length ℓ moves with speed <em>v</em>, the field is perpendicular to its motion and the rod lies along the force direction on positive charges. The motional emf then has magnitude Bℓv.</p>
    <p>The flux method gives the same result for a rod sliding on ideal parallel conductors. The loop area grows at rate ℓv, so the flux grows at rate Bℓv if the field is normal to the loop. The current’s field must oppose that growth. If an entire closed loop translates at constant speed within a uniform field with its area and orientation fixed, the net flux stays constant and its net induced emf is zero.</p>
    <p><strong>Worked example.</strong> If B = 0.20 T, ℓ = 0.30 m and v = 4.0 m/s in the perpendicular arrangement, the emf is 0.24 V. Doubling the speed doubles the induced emf while the other quantities stay fixed.</p>
</section>

<section id="section-5">
    <h2>Self-inductance and mutual inductance</h2>
    <p>Self-induction occurs when a coil’s own changing current changes its flux linkage. For a coil of fixed geometry and linear response, NΦ = LI and the self-induced emf is ε = −L dI/dt. <em>L</em> is the self-inductance. When current increases, the induced emf opposes the increase. When current decreases, it tends to keep the current flowing.</p>
    <p>In mutual induction, a change of current <em>I</em><sub>1</sub> in one coil changes the linkage of a nearby second coil. With fixed geometry and a consistent orientation, the second coil’s emf is ε<sub>2</sub> = −M dI<sub>1</sub>/dt, where <em>M</em> is the mutual inductance. Both <em>L</em> and <em>M</em> are measured in henries. One henry gives an emf of 1 V for a current change of 1 A/s in the corresponding coil.</p>
    <p><strong>Worked examples.</strong> For L = 0.24 H and a current rise from 1.5 A to 4.5 A in 0.060 s, the average back emf has magnitude 12 V. For M = 80 mH and a primary current falling from 2.5 A to 0.5 A in 0.10 s, the secondary emf has magnitude 1.6 V. A constant primary current would induce zero secondary emf after the transient.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>Why can a high magnetic field produce no emf in a stationary coil?</li><li>A 100-turn coil’s flux falls from 0.004 Wb to 0.001 Wb per turn in 0.020 s. Find the magnitude of the average emf.</li><li>A north pole recedes from a closed loop. Which pole does the near face of the loop present?</li><li>Find the current for a 0.60 V induced emf in a closed, effectively resistive 3.0 Ω circuit.</li><li>A coil develops 8 V when its own current changes at 20 A/s. Find its inductance and name the effect.</li></ol>
    <p><strong>Answers.</strong> (1) Linkage must change. A steady field and fixed coil produce constant linkage. (2) 100 × 0.003/0.020 = 15 V. (3) Its near face is south and attracts the receding north pole. (4) 0.20 A. (5) 8/20 = 0.40 H. This is self-induction because the changing current and emf are in the same coil.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf#page=14">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
