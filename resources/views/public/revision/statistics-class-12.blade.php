@section('outline')
    <ol>
        <li><a href="#section-1">Centre and spread</a></li>
        <li><a href="#section-2">Variance and standard deviation</a></li>
        <li><a href="#section-3">Grouped data and transformations</a></li>
        <li><a href="#section-4">Describe variation in a probability problem</a></li>
        <li><a href="#section-5">Practice and model answers</a></li>
    </ol>
@endsection
<details class="chapter-jump">
    <summary>In this chapter</summary>
    @yield('outline')
</details>

<p class="takeaway mb-6">Class XI Mathematics foundation · Descriptive Statistics. The expected-value example connects it to data and probability reasoning in Class XII.</p>

@verbatim
<section id="section-1">
    <h2>Centre and spread</h2>
    <p>Data can share a mean but differ strongly in spread. The sets {4,5,6} and {0,5,10} both have mean 5. The first has range 2 while the second has range 10. Range is maximum minus minimum. It is easy to compute and highly sensitive to extreme values.</p><p>Mean deviation about a centre A is the average of |x−A|. For values x<sub>i</sub> with frequencies f<sub>i</sub>, use Σf<sub>i</sub>|x<sub>i</sub>−A| / Σf<sub>i</sub>. A may be the mean or median as specified. Absolute values prevent positive and negative deviations from cancelling.</p>
</section>

<section id="section-2">
    <h2>Variance and standard deviation</h2>
    <p>For a complete data set of size N with mean μ, population variance σ² = Σ(x<sub>i</sub>−μ)²/N. Standard deviation σ is its positive square root, measured in the original units. With frequencies use N = Σf<sub>i</sub> and multiply each squared deviation by f<sub>i</sub>. An equivalent shortcut is σ² = [Σf<sub>i</sub>x<sub>i</sub>²/N] − μ².</p><p><strong>Worked example.</strong> With observations 2,4,4,6, the mean is 4. Squared deviations are 4,0,0,4, so variance is 8/4 = 2 and standard deviation √2. Mean deviation about 4 is (2+0+0+2)/4 = 1. These calculations describe this entire data set and use N.</p>
</section>

<section id="section-3">
    <h2>Grouped data and transformations</h2>
    <table><thead><tr><th>Interval</th><th>Midpoint x</th><th>Frequency f</th><th>fx</th><th>fx²</th></tr></thead><tbody><tr><td>0–10</td><td>5</td><td>2</td><td>10</td><td>50</td></tr><tr><td>10–20</td><td>15</td><td>5</td><td>75</td><td>1125</td></tr><tr><td>20–30</td><td>25</td><td>3</td><td>75</td><td>1875</td></tr><tr><td>Total</td><td>—</td><td>10</td><td>160</td><td>3050</td></tr></tbody></table><p>Treat each class as represented by its midpoint. The estimated mean is 160/10 = 16 and variance 3050/10 − 16² = 49, giving standard deviation 7. Replacing data x by y = a + bx adds a shift to the mean and multiplies each deviation by b. Variance scales by b² and standard deviation by |b|.</p>
</section>

<section id="section-4">
    <h2>Describe variation in a probability problem</h2>
    <p>Descriptive dispersion helps compare risks. Imagine two marking schemes produce scores of either 0 or 10 in equal proportions, or 4 or 6 in equal proportions. Both means are 5. The first has variance (25 + 25)/2 = 25; the second has variance (1 + 1)/2 = 1. The same average can hide very different outcomes.</p><p><strong>Check.</strong> Multiplying each value by 2 multiplies standard deviation by 2, whereas adding 3 changes the mean but leaves spread unchanged. In a probability model, use weights equal to probabilities. In descriptive data, use the actual frequencies from the sample or population.</p>
</section>

<section id="section-5">
    <h2>Practice and model answers</h2>
    <ol><li>Find the range and mean deviation about the mean of 1, 3, 5, 7.</li><li>Find the variance of 6, 6, 8, 8.</li><li>An exam score set has mean 20 and standard deviation 3. Each score is replaced by 2x+5. Find the new mean and standard deviation.</li><li>Why is a midpoint calculation for grouped data approximate?</li></ol><p><strong>Answers.</strong> (1) Range 6. The deviations from 4 are 3,1,1,3 in magnitude, so mean deviation is 2. (2) The mean is 7 and each squared deviation is 1, so variance is 1. (3) Mean 45 and standard deviation 6. (4) The calculation substitutes the midpoint for every value in a class.</p>
    <p class="source">Further reading · <a href="https://cbseacademic.nic.in/web_material/CurriculumMain27/SecPart2/Maths_SecP2_2026-27.pdf">CBSE Maths curriculum, 2026–27</a></p>
</section>

@endverbatim
