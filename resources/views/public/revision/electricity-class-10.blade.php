@section('outline')
    <ol>
        <li><a href="#section-1">Current, voltage and circuits</a></li>
        <li><a href="#section-2">Ohm’s law and what changes resistance</a></li>
        <li><a href="#section-3">Resistors in series and parallel</a></li>
        <li><a href="#section-4">Heating, power and energy bills</a></li>
        <li><a href="#section-5">Practice questions and answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Current, voltage and circuits</h2>
    <p>Electric current is the rate of flow of charge. I = Q/t, so one ampere equals one coulomb per second. Conventional current in an external circuit points from the positive terminal towards the negative terminal. Electrons in a metallic wire drift the other way.</p>
    <p>Potential difference is work per unit charge: V = W/Q. One volt means one joule per coulomb. A cell creates a potential difference. A complete conducting path allows a sustained current. Opening a switch breaks the path.</p>
    <h3>Choose the connection before taking a reading</h3><ul><li>Connect an <strong>ammeter</strong> in series to measure the current through a component. Its resistance should be very small.</li><li>Connect a <strong>voltmeter</strong> in parallel across a component to measure the potential difference. Its resistance should be large.</li><li>Always include the unit. If 18 C passes in 6 s, I = 18/6 = 3 A. If moving that charge transfers 36 J, V = 36/18 = 2 V.</li></ul>
</section>

<section id="section-2">
    <h2>Ohm’s law and what changes resistance</h2>
    <p>For an ohmic conductor at constant temperature, V = IR. The resistance R is measured in ohms (Ω). If you plot V against I, the slope is R. A straight line through the origin indicates constant resistance across the measured range.</p>
    <p>A uniform wire has R = ρL/A, where L is its length, A its cross-sectional area and ρ its resistivity in Ω m. Doubling L doubles R. Doubling A halves R. Resistivity describes the material at a stated temperature. A shorter sample can have lower resistance than a longer sample of the same material even though their resistivities match.</p>
    <p><strong>Worked example.</strong> A wire of resistance 8 Ω is replaced by one of the same material, double the original length and four times the original cross-sectional area. The new resistance is 8 × 2/4 = 4 Ω.</p>
    <p>Heating a metallic wire usually increases its resistance. An incandescent lamp filament therefore need not have a straight V–I graph over a wide range.</p>
</section>

<section id="section-3">
    <h2>Resistors in series and parallel</h2>
    <table><thead><tr><th>Connection</th><th>What stays equal?</th><th>Equivalent resistance</th></tr></thead><tbody><tr><th>Series</th><td>Same current through every resistor</td><td>R<sub>s</sub> = R<sub>1</sub> + R<sub>2</sub> + …</td></tr><tr><th>Parallel</th><td>Same voltage across each branch</td><td>1/R<sub>p</sub> = 1/R<sub>1</sub> + 1/R<sub>2</sub> + …</td></tr></tbody></table>
    <p>Voltages add in series because the energy transferred per unit charge adds across components. Branch currents add in parallel because the total charge flow splits at a junction and recombines later.</p>
    <p><strong>Worked example.</strong> For 6 Ω and 3 Ω in parallel, 1/R = 1/6 + 1/3 = 1/2, giving 2 Ω. A 12 V supply sends 2 A through the 6 Ω branch and 4 A through the 3 Ω branch. The total is 6 A, which also equals 12/2. The equivalent resistance is smaller than either branch resistance.</p>
    <p>Homes use parallel circuits so that appliances receive the supply voltage and can be switched independently.</p>
</section>

<section id="section-4">
    <h2>Heating, power and energy bills</h2>
    <p>Energy transferred electrically in time t is VIt. If it all becomes heat in a resistor, Joule’s law gives H = I<sup>2</sup>Rt. Electric heaters use resistance to produce useful heat. A fuse operates when too much current heats its element until it melts and breaks the circuit.</p>
    <p>Power is energy transferred per second. P = VI = I<sup>2</sup>R = V<sup>2</sup>/R for a resistor. Which form is convenient depends on the quantities given. When the current is fixed, higher R gives higher power. When the voltage is fixed, higher R gives lower power.</p>
    <p><strong>Worked example.</strong> A 1.2 kW appliance runs for 30 minutes. Energy = 1.2 × 0.5 = 0.60 kWh. Since 1 kWh = 3.6 × 10<sup>6</sup> J, this is 2.16 × 10<sup>6</sup> J. At Rs 8 per kWh, the energy charge is Rs 4.80.</p>
    <p class="takeaway"><strong>Read the unit.</strong> Watts and kilowatts measure power. Kilowatt-hours and joules measure energy.</p>
</section>

<section id="section-5">
    <h2>Practice questions and answers</h2>
    <h3>1. Find the current through 4 Ω at 10 V.</h3><p>I = V/R = 10/4 = 2.5 A.</p>
    <h3>2. Two 8 Ω resistors are connected in series. Replace the connection with parallel. How does R change?</h3><p>Series gives 8 + 8 = 16 Ω. In parallel, R = 4 Ω, a quarter of the series value.</p>
    <h3>3. Calculate heat generated by 2 A through 5 Ω for 60 s.</h3><p>H = I<sup>2</sup>Rt = 4 × 5 × 60 = 1200 J.</p>
    <h3>4. A 60 W bulb and a 100 W bulb are rated for the same voltage. Which has greater resistance at its rated output?</h3><p>The 60 W bulb. At fixed V, R = V<sup>2</sup>/P, so the smaller power corresponds to the larger resistance.</p>
    <h3>5. How much energy does a 75 W fan use in 8 hours?</h3><p>75 W = 0.075 kW, so E = 0.075 × 8 = 0.60 kWh.</p><p class="source"><strong>Further reading</strong> · <a href="https://www.ncert.nic.in/textbook/pdf/jesc111.pdf">NCERT, Science, Chapter 11</a></p>
</section>

@endverbatim
