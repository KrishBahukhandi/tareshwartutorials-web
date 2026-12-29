@section('outline')
    <ol>
        <li><a href="#section-1">Read a grouped distribution</a></li>
        <li><a href="#section-2">Calculate the mean three ways</a></li>
        <li><a href="#section-3">Median and mode</a></li>
        <li><a href="#section-4">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

@verbatim
<section id="section-1">
    <h2>Read a grouped distribution</h2>
    <p>Grouping puts measurements into intervals and reports a frequency for each. Use continuous class intervals with no gaps, such as 0–10 and 10–20, taking the upper boundary as the start of the next class. A class mark is the midpoint. For frequency 7 in 10–20, use xᵢ = 15 when estimating the mean.</p><table><thead><tr><th>Interval</th><th>Frequency fᵢ</th><th>Class mark xᵢ</th><th>Running total</th></tr></thead><tbody><tr><td>0–10</td><td>3</td><td>5</td><td>3</td></tr><tr><td>10–20</td><td>7</td><td>15</td><td>10</td></tr><tr><td>20–30</td><td>12</td><td>25</td><td>22</td></tr><tr><td>30–40</td><td>8</td><td>35</td><td>30</td></tr></tbody></table>
</section>

<section id="section-2">
    <h2>Calculate the mean three ways</h2>
    <p><strong>Direct.</strong> Multiply each class mark by its frequency. In the table above, Σfᵢxᵢ = 15 + 105 + 300 + 280 = 700. Divide by N = 30, so the mean is 70/3 ≈ 23.33.</p><p><strong>Assumed mean.</strong> Select a convenient class mark a and write dᵢ = xᵢ − a. Then mean = a + Σfᵢdᵢ/N. For a = 25, the weighted deviations total −50, so the mean is 25 − 50/30.</p><p><strong>Step deviation.</strong> If class width is h, use uᵢ = (xᵢ − a)/h, then mean = a + hΣfᵢuᵢ/N. For h = 10 the coded values are −2, −1, 0, 1. Their weighted sum is −5, yielding 25 − 50/30 again. These methods differ only in how they organise the same arithmetic.</p>
</section>

<section id="section-3">
    <h2>Median and mode</h2>
    <p><strong>Median.</strong> Locate the class in which the running total reaches N/2. Use median = L + h(N/2 − C)/f, where L is its lower boundary, C is the preceding cumulative frequency and f is the median class frequency. In the table, N/2 = 15 lies in 20–30, so median = 20 + 10(15 − 10)/12 ≈ 24.17.</p><p><strong>Mode.</strong> For equal-width classes with a single most frequent class, use mode = L + h(f₁ − f₀)/(2f₁ − f₀ − f₂). Here f₁ is the modal class frequency, f₀ is the one before and f₂ the one after. In the table the mode is 20 + 10(12 − 7)/(24 − 7 − 8) ≈ 25.56.</p><p>These formulas estimate values from grouped data. Use class boundaries in the formulas. For inclusive intervals 10–19 and 20–29 with integer measurements, the continuous boundaries become 9.5–19.5 and 19.5–29.5.</p>
</section>

<section id="section-4">
    <h2>Practice and model answers</h2>
    <p>For 0–10, 10–20, 20–30 and 30–40, suppose the respective frequencies are 2, 6, 8 and 4. Find the mean, median and mode. Identify the classes used for the latter two.</p><p><strong>Mean.</strong> Σfᵢxᵢ = 10 + 90 + 200 + 140 = 440. N = 20, so the mean is 22.</p><p><strong>Median.</strong> The cumulative counts are 2, 8, 16 and 20. The 10th position lies in 20–30, so estimate 20 + 10(10 − 8)/8 = 22.5.</p><p><strong>Mode.</strong> The modal class is 20–30. Mode = 20 + 10(8 − 6)/(16 − 6 − 4) = 20 + 10/3 ≈ 23.33.</p><p class="source">Further reading: <a href="https://www.ncert.nic.in/textbook/pdf/jemh1ps.pdf">NCERT Class 10 Mathematics contents</a> · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart1/Maths_SecP1X_2026-27.pdf">CBSE Class 10 Mathematics curriculum, 2026–27</a></p>
</section>

@endverbatim
