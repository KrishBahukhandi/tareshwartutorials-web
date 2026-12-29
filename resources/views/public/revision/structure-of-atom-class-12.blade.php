@section('outline')
    <ol>
        <li><a href="#section-1">Evidence for parts of the atom</a></li>
        <li><a href="#section-2">Light, spectra and the Bohr model</a></li>
        <li><a href="#section-3">Orbitals and quantum numbers</a></li>
        <li><a href="#section-4">Electron configurations</a></li>
        <li><a href="#section-5">Use electron counts in coordination chemistry</a></li>
        <li><a href="#section-6">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Chemistry foundation · Structure of Atom. Electron configurations prepare you for Class XII d-block elements and coordination compounds.</p>

@verbatim
<section id="section-1">
    <h2>Evidence for parts of the atom</h2>
    <p>Atomic number Z counts protons and identifies the element. Mass number A counts protons plus neutrons. An atom with Z = 17 and A = 37 has 20 neutrons. Its chloride ion has 18 electrons. Isotopes have the same Z and different A. Isobars share A and differ in Z.</p><p>Deflection of cathode rays by electric and magnetic fields showed the presence of negative particles in atoms. Thomson’s model embedded electrons in distributed positive charge. Rutherford’s scattering observations showed that most particles passed nearly straight through while a small fraction deflected strongly. This led to the model of a small, positive nucleus surrounded by mostly empty space.</p>
</section>

<section id="section-2">
    <h2>Light, spectra and the Bohr model</h2>
    <p>For light in vacuum c = fλ. Photon energy E = hf = hc/λ. An atomic line spectrum reveals discrete energy differences. Bohr’s hydrogen-like model gives E<sub>n</sub> = −13.6Z²/n² eV for a one-electron species. Absorption raises the electron to a higher level. Emission releases a photon on a downward transition.</p><p><strong>Worked example.</strong> For hydrogen, n = 4 to n = 2 releases 13.6(1/4 − 1/16) = 2.55 eV. Using hc ≈ 1240 eV·nm, λ ≈ 486 nm. The model explains hydrogen-like lines but cannot account for the full spectra of many-electron atoms.</p>
</section>

<section id="section-3">
    <h2>Orbitals and quantum numbers</h2>
    <p>Matter-wave behaviour is described by λ = h/p. The uncertainty relation ΔxΔp<sub>x</sub> ≥ ℏ/2 limits simultaneous precision in position and momentum, so an orbital describes a probability distribution. Principal quantum number n indicates a shell. For a given n, l ranges from 0 to n − 1, corresponding to s, p, d and f for l = 0, 1, 2 and 3. The values m<sub>l</sub> = −l, …, +l label orbitals. The spin projection m<sub>s</sub> has values ±½.</p><table><thead><tr><th>Subshell</th><th>Orbitals</th><th>Maximum electrons</th></tr></thead><tbody><tr><td>s</td><td>1</td><td>2</td></tr><tr><td>p</td><td>3</td><td>6</td></tr><tr><td>d</td><td>5</td><td>10</td></tr><tr><td>f</td><td>7</td><td>14</td></tr></tbody></table>
</section>

<section id="section-4">
    <h2>Electron configurations</h2>
    <p>Fill low-energy orbitals first. The n + l guide uses the lower sum first, then the lower n when the sums tie. Pauli exclusion allows up to two electrons with opposite spin in any one orbital. Hund’s rule fills equal-energy orbitals singly with parallel spins before pairing. Nitrogen has 1s² 2s² 2p³, so it has three unpaired electrons in the three 2p orbitals. Chromium and copper illustrate configurations that depart from the simplest filling prediction, [Ar] 3d⁵ 4s¹ and [Ar] 3d¹⁰ 4s¹.</p>
</section>

<section id="section-5">
    <h2>Use electron counts in coordination chemistry</h2>
    <p>For a first-row transition-metal ion, write the ground-state neutral configuration and then remove electrons from 4s before 3d. Neutral iron is [Ar] 3d⁶ 4s². Fe²⁺ is [Ar] 3d⁶ and Fe³⁺ is [Ar] 3d⁵.</p><p><strong>Worked bookkeeping.</strong> For [Fe(CN)₆]⁴⁻, let the iron oxidation state be x. Then x + 6(−1) = −4, so x = +2 and the metal is d⁶. The number six counts donor atoms attached in this example; the sign of the whole ion does not directly give the oxidation state.</p><p><strong>Check.</strong> [Fe(CN)₆]³⁻ has Fe in oxidation state +3 and a d⁵ count. The chemical environment of the ion controls how those electrons occupy split energy levels, a later Class XII topic.</p>
</section>

<section id="section-6">
    <h2>Practice and model answers</h2>
    <ol><li>Give the ground-state configuration and number of unpaired electrons for oxygen, Z = 8.</li><li>Can n = 2 and l = 2 occur together?</li><li>Find the energy needed to ionise hydrogen from n = 2.</li></ol><p><strong>Answers.</strong> (1) 1s² 2s² 2p⁴. The p orbitals hold one pair and two single electrons. (2) No. The permitted l values are 0 and 1. (3) 0 − (−13.6/4) = 3.4 eV.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Chemistry_SecP2_2026-27.pdf">CBSE Chemistry curriculum, 2026–27</a></p>
</section>

@endverbatim
