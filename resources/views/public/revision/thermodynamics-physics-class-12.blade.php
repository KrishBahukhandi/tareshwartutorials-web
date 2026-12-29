@section('outline')
    <ol>
        <li><a href="#section-1">System, equilibrium and temperature</a></li>
        <li><a href="#section-2">First law and work diagrams</a></li>
        <li><a href="#section-3">Compare common processes</a></li>
        <li><a href="#section-4">Second law and reversibility</a></li>
        <li><a href="#section-5">Energy transfer and power in a device</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Physics foundation · Thermodynamics. This is the physical treatment of heat, work and energy, with a Class XII circuit application.</p>

@verbatim
<section id="section-1">
    <h2>System, equilibrium and temperature</h2>
    <p>A thermodynamic system is the matter or region selected for study. Surroundings lie outside its boundary. Describe a gas in equilibrium by quantities such as pressure P, volume V, temperature T and amount n. For an ideal gas PV = nRT, an equation of state linking those quantities. The zeroth law says that if two bodies are each in thermal equilibrium with a third, they are in thermal equilibrium with one another. This makes thermometer comparisons possible.</p><p>Internal energy U is a state function. Heat and work measure energy crossing the boundary during a process. Their values depend on the process used to connect two states.</p>
</section>

<section id="section-2">
    <h2>First law and work diagrams</h2>
    <p>Use Q positive for heat entering the system and W positive for work done by the system. The first law is ΔU = Q − W. For quasistatic pressure–volume work, W is the signed area under the process curve. Expansion makes this work positive. At a constant pressure of 120 kPa, an expansion by 0.003 m³ does 360 J of work. If 560 J enters as heat, internal energy rises by 200 J.</p><p>When work is defined as positive on the system, the same energy balance is written ΔU = Q + W<sub>on</sub>. State the convention before inserting signs.</p>
</section>

<section id="section-3">
    <h2>Compare common processes</h2>
    <table><thead><tr><th>Process</th><th>Constraint</th><th>Immediate consequence</th></tr></thead><tbody><tr><td>Isochoric</td><td>Fixed volume</td><td>Pressure–volume work vanishes</td></tr><tr><td>Isobaric</td><td>Fixed pressure</td><td>W = PΔV</td></tr><tr><td>Isothermal ideal gas</td><td>Fixed temperature</td><td>ΔU = 0 and Q = W</td></tr><tr><td>Adiabatic</td><td>No heat exchange</td><td>ΔU = −W</td></tr><tr><td>Cyclic</td><td>Returns to initial state</td><td>Net heat equals net work</td></tr></tbody></table><p>Adiabatic compression of an ideal gas increases temperature because the work done on the gas raises its internal energy. Over a quasistatic cycle the net work is the signed area enclosed by the P–V loop.</p>
</section>

<section id="section-4">
    <h2>Second law and reversibility</h2>
    <p>Heat flows spontaneously from hotter to colder bodies. A refrigerator moves heat in the reverse direction by consuming work. No cyclic device can convert all the heat absorbed from a single reservoir into work with no other effect. A reversible idealisation can be undone while restoring both system and surroundings. Friction and heat transfer through a finite temperature difference make actual processes irreversible.</p>
</section>

<section id="section-5">
    <h2>Energy transfer and power in a device</h2>
    <p>Keep stored energy, heat and work separate. Temperature tells you something about the state of the material. Heat is energy transferred because of a temperature difference. Work transfers energy by another process, such as an electric potential difference moving charge.</p><p><strong>Worked example.</strong> A resistor takes 12 V at 2 A for 40 s. Electrical energy supplied is VIt = 960 J. If the resistor and a block together lose 160 J of heat during the interval, their internal energy rises by 800 J. If the block-resistor heat capacity is 200 J/K and no phase changes occur, its temperature rise is 4 K.</p><p>Identify the boundary before choosing signs. If the system is the resistor alone, energy transferred from the resistor to the block must be included separately.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>A gas loses 80 J as heat and receives 130 J of compression work. Find ΔU.</li><li>An ideal gas expands isothermally doing 220 J of work. Find Q and ΔU.</li><li>A gas completes a cycle with net heat input 170 J. Find its net work.</li></ol><p><strong>Answers.</strong> (1) Q = −80 J and W = −130 J, so ΔU = +50 J. (2) ΔU = 0 and Q = +220 J. (3) The system returns to the same state, so ΔU = 0 and net work is +170 J.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Physics_SecP2_2026-27.pdf">CBSE Physics curriculum, 2026–27</a></p>
</section>

@endverbatim
