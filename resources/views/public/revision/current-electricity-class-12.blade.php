@section('outline')
    <ol>
        <li><a href="#section-1">Current, drift velocity and mobility</a></li>
        <li><a href="#section-2">Resistance, resistivity and characteristic curves</a></li>
        <li><a href="#section-3">Electrical power, energy and cell voltage</a></li>
        <li><a href="#section-4">Combining cells and applying Kirchhoff’s rules</a></li>
        <li><a href="#section-5">Balance in a Wheatstone bridge</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XII Physics · CBSE Chapter 3. Notes, solved examples and practice answers for the 2026–27 theory syllabus.</p>

@verbatim
<section id="section-1">
    <h2>Current, drift velocity and mobility</h2>
    <p>Electric current is the rate at which signed charge crosses a surface, I = dQ/dt. One ampere corresponds to one coulomb per second. Conventional current points in the direction of positive charge flow. In a metallic wire the mobile carriers are electrons, so their mean drift is opposite to the electric field and the conventional current. Electrons also have random motion, which gives no net current in a metal at equilibrium.</p>
    <p>In a wire of cross-sectional area A and carrier number density n, carriers moving with drift speed v<sub>d</sub> sweep a volume Av<sub>d</sub>Δt through the cross section in time Δt. The magnitude of the charge carried is neAv<sub>d</sub>Δt, giving I = neAv<sub>d</sub>. The current density magnitude is J = I/A. Mobility is μ = v<sub>d</sub>/E for the magnitude of the drift due to field E in the linear regime. In a simple collision model μ = eτ/m, with mean relaxation time τ and electron mass m, so conductivity is σ = neμ.</p>
    <p><strong>Worked example.</strong> For n = 8.0 × 10<sup>28</sup> m<sup>−3</sup>, A = 1.0 mm² and I = 1.6 A, v<sub>d</sub> = 1.6/[(8.0 × 10<sup>28</sup>)(1.6 × 10<sup>−19</sup>)(10<sup>−6</sup>)] ≈ 1.25 × 10<sup>−4</sup> m/s. Drift speed is a mean of the carriers’ motion. A circuit can respond to a change in its field much sooner than any electron could drift the length of the wire.</p>
</section>

<section id="section-2">
    <h2>Resistance, resistivity and characteristic curves</h2>
    <p>An ohmic component obeys V = IR with constant R under fixed physical conditions. The slope of V plotted against I is R. On a plot of I against V the slope is 1/R. A filament’s temperature rises as its current increases, changing its resistance and curving its characteristic. A diode also has a nonlinear characteristic. For a nonlinear element, the ratio V/I at a given operating point and the local slope dV/dI can differ.</p>
    <p>A uniform wire has R = ρL/A, where ρ is the resistivity in Ω m. Conductivity σ = 1/ρ has units S/m. Doubling length at fixed area doubles R. A thicker sample of the same length and material has a smaller R. Near reference temperature T₀, many metals approximately obey R(T) = R₀[1 + α(T − T₀)] over a limited range. For metals α is usually positive. Over suitable ranges a semiconductor shows decreasing resistance with increasing temperature as more carriers become available.</p>
    <p><strong>Worked example.</strong> A wire with R₀ = 20.0 Ω at 20 °C has α = 0.0040 °C<sup>−1</sup>. At 70 °C, R ≈ 20.0[1 + 0.0040(50)] = 24.0 Ω. The temperature difference may be expressed in Celsius degrees or kelvin here.</p>
</section>

<section id="section-3">
    <h2>Electrical power, energy and cell voltage</h2>
    <p>Electrical power delivered to a component is P = VI. Over a duration t at constant P, energy transfer is W = Pt. For an ohmic resistor, P = I²R = V²/R. The kilowatt-hour is a unit of energy equal to 3.6 × 10<sup>6</sup> J. At fixed voltage a lower resistance dissipates more power, while at fixed current a larger resistance dissipates more.</p>
    <p>A cell’s emf ε is the energy it supplies per unit charge by its internal non-electrostatic processes. With zero current the terminal voltage equals the emf. The internal resistance r produces a drop Ir when the cell supplies I, giving V = ε − Ir. When an external source drives current into the positive terminal to charge it, V = ε + Ir. For a discharging cell attached to a resistor R, I = ε/(R+r).</p>
    <p><strong>Worked example.</strong> A cell with ε = 1.50 V and r = 0.50 Ω drives a 2.50 Ω load. I = 1.50/3.00 = 0.50 A, and V across the load is 1.25 V. The load receives 0.625 W and the internal dissipation is 0.125 W. Their sum equals εI = 0.750 W.</p>
</section>

<section id="section-4">
    <h2>Combining cells and applying Kirchhoff’s rules</h2>
    <p>For cells in series, add their internal resistances. Add the emfs algebraically according to orientation. N identical cells aligned in series give Nε and Nr. N identical cells connected in parallel with matching polarities give ε and r/N because they share the same terminal voltage and divide the current equally. These parallel expressions assume identical cells.</p>
    <p>Kirchhoff’s junction rule, ΣI<sub>in</sub> = ΣI<sub>out</sub>, follows from charge conservation in a steady circuit. The loop rule, ΣΔV = 0, says that electrical potential returns to its starting value around a closed loop in a steady circuit. Along the assigned current through a resistor use −IR. Against it use +IR. Crossing a cell from negative to positive adds +ε; reversing the crossing subtracts ε. Include its internal resistor as a separate drop.</p>
    <p><strong>Worked example.</strong> In a single loop a 9.0 V source and 3.0 V source oppose each other, and 2.0 Ω and 4.0 Ω resistors are in series. Taking the 9.0 V source as a rise, 9.0 − 3.0 − 2.0I − 4.0I = 0, hence I = 1.0 A in the assumed direction. Starting in the reverse direction would give −1.0 A, indicating the same physical flow.</p>
</section>

<section id="section-5">
    <h2>Balance in a Wheatstone bridge</h2>
    <p>Put a source across nodes A and C. On one branch, put resistor P between A and B and Q between B and C. On the other branch, put R between A and D and S between D and C. A galvanometer joins B and D. It reads zero at balance because B and D have equal potentials. The drop from A to B then equals the drop from A to D, and the drop from B to C equals the drop from D to C. Dividing the equal-drop relations gives P/Q = R/S. At balance each branch may still carry current.</p>
    <p><strong>Worked example.</strong> Take P = 100 Ω, Q = 150 Ω and R = 200 Ω. The value S = QR/P = 300 Ω balances the bridge. To check, with 5.0 V across A and C the currents in the branches are 0.020 A and 0.010 A. Both A-to-midpoint drops are 2.0 V, so the meter carries no current.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <h3>1. What happens to drift speed when the wire’s area doubles at fixed current and n?</h3><p>It halves since v<sub>d</sub> = I/(neA). The current density halves as well.</p>
    <h3>2. Compare three identical 2.0 V cells with r = 0.60 Ω in aiding series and in parallel.</h3><p>The series combination gives 6.0 V with 1.80 Ω internal resistance. The parallel combination gives 2.0 V with 0.20 Ω internal resistance.</p>
    <h3>3. A 60 W device runs for 30 minutes at rated power. How much energy does it transfer?</h3><p>W = 60 × 1800 = 1.08 × 10<sup>5</sup> J, equivalent to 0.030 kWh.</p>
    <h3>4. What does a negative current found from Kirchhoff’s equations mean?</h3><p>The current flows opposite to the chosen arrow. Its magnitude is the absolute value of the solution.</p>
    <p>See the <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Class XII Physics theory syllabus for 2026–27</a>.</p>
</section>

@endverbatim
