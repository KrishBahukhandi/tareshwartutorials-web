@section('outline')
    <ol>
        <li><a href="#section-1">Read a magnetic field</a></li>
        <li><a href="#section-2">Fields made by electric current</a></li>
        <li><a href="#section-3">What happens when a current meets a field?</a></li>
        <li><a href="#section-4">Induction, AC and household safety</a></li>
        <li><a href="#section-5">Practice questions and answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Read a magnetic field</h2>
    <p>A compass needle aligns with the local magnetic field. Its north-seeking end defines the direction of the field at its position. Field lines show this direction at each point and are more closely spaced where the field is stronger.</p>
    <p>For a bar magnet, the lines point from north to south outside the magnet and return through the magnet, making closed curves. Lines never cross. If two lines crossed, the compass would have to point in two directions at one position.</p>
    <h3>Compare two positions</h3><p>Close to a magnet’s pole, the field is generally stronger than much farther away. Place a small compass in a drawing of the field and align it along the local line. The arrow tells you which end is north-seeking. The density of lines gives a qualitative comparison of strength.</p>
</section>

<section id="section-2">
    <h2>Fields made by electric current</h2>
    <p>Current through a straight conductor makes circular magnetic field lines centred on the wire. Point the right thumb in the direction of conventional current. Your curled fingers give the field direction. Increasing current strengthens the field. Moving away from the wire weakens it.</p>
    <p>For a current-carrying loop, the contributions from its parts reinforce one another near the centre. More turns at the same current give a stronger field. Looking at a face of the loop, anticlockwise current gives an outward field, so that face behaves as a north pole.</p>
    <p>A <strong>solenoid</strong> is a long coil of wire. Its current produces an approximately uniform field inside. Near the ends the field spreads like the field around a bar magnet. A soft iron core can strengthen the field while current flows, making an electromagnet. Relays use this temporary magnetic effect to move a contact.</p>
</section>

<section id="section-3">
    <h2>What happens when a current meets a field?</h2>
    <p>A current-carrying wire can experience a force in an external magnetic field. The force is greatest when current and field are perpendicular, and zero when they are parallel. Reversing either the current or the field reverses the force. Reversing both restores the previous force direction.</p>
    <p>Use <strong>Fleming’s left-hand rule</strong>. Hold thumb, forefinger and middle finger perpendicular to one another. The forefinger points along the field, the middle finger along conventional current and the thumb along the force.</p>
    <p>In a simple DC motor, opposite sides of a coil carry current in opposite directions, so magnetic forces on them produce a turning effect. A split ring reverses coil current every half-turn so that the coil can keep turning in the same sense. The motor transfers electrical energy into mechanical energy.</p>
</section>

<section id="section-4">
    <h2>Induction, AC and household safety</h2>
    <p>A changing magnetic field through a coil can induce a potential difference and, in a closed circuit, a current. Moving a magnet into a coil changes the linked field. Holding the magnet still gives no sustained induced current. Reversing the movement reverses the induced current. Faster movement can increase the effect.</p>
    <p>A generator uses rotation to change the field linked with a coil and transfer mechanical energy to electrical energy. Alternating current (AC) reverses direction periodically. Direct current (DC) flows in one direction. A 50 Hz AC supply completes 50 cycles each second.</p>
    <h3>Household connections</h3><p>The live conductor has an alternating potential relative to neutral. The earth connection gives current a low-resistance path if a live conductor touches exposed metal. A fuse or circuit breaker on the live side can disconnect a fault. Overloading draws too much current through a circuit, while a short circuit joins different potentials through very low resistance. Both can cause dangerous heating.</p>
    <p>Appliances are wired in parallel so every branch receives the supply voltage. The protective earth and the fuse play different roles. Earthing provides a path for fault current, and a suitable protective device opens the circuit.</p>
</section>

<section id="section-5">
    <h2>Practice questions and answers</h2>
    <h3>1. A wire carries current towards you. Which way is the field as you look at it?</h3><p>Point the right thumb towards yourself. The curled fingers show an anticlockwise field in your view.</p>
    <h3>2. What changes if both current and field are reversed in a motor diagram?</h3><p>The force direction stays the same. Reversing each factor separately would reverse the force once.</p>
    <h3>3. A magnet is held still close to a closed coil. Why does the meter show no steady induced current?</h3><p>The magnetic field linked with the coil stays constant. Induction requires change.</p>
    <h3>4. Distinguish the main energy transfers in a motor and a generator.</h3><p>A motor uses electrical energy to produce motion. A generator uses motion to produce electrical energy.</p>
    <h3>5. How can too many appliances on a circuit cause a fire risk?</h3><p>Their combined current increases. The rate of heating in wiring is proportional to I<sup>2</sup>, so an overloaded wire can become dangerously hot.</p><p class="source"><strong>Further reading</strong> · <a href="https://www.ncert.nic.in/textbook/pdf/jesc112.pdf">NCERT, Science, Chapter 12</a></p>
</section>

@endverbatim
