<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 leading-tight tracking-tight uppercase">
            ANALISA RENDEMEN BULANAN
        </h2>
    </x-slot>

    <div class="py-6 px-2 md:px-6">
        <!-- Excel-Like Table Container -->
        <div class="bg-white border border-gray-300 shadow-sm overflow-hidden mb-8 text-xs font-sans" style="font-family: 'Arial', sans-serif;">
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap">
                    <thead>
                        <!-- Header Row 1 -->
                        <tr class="bg-[#4a3556] text-white">
                            <th rowspan="2" class="border border-gray-400 px-2 py-1 text-center w-64 uppercase tracking-widest font-bold">URAIAN</th>
                            <th rowspan="2" class="border border-gray-400 px-1 py-1 text-center w-12 text-[10px]">SA-<br>TU</th>
                            <th colspan="12" class="border border-gray-400 px-2 py-1 text-center tracking-widest font-bold">BULAN</th>
                        </tr>
                        <!-- Header Row 2 -->
                        <tr class="bg-[#4a3556] text-white">
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">JAN</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">FEB</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">MAR</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">APR</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">MAY</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">JUN</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">JUL</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">AUG</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">SEP</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">OCT</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">NOV</th>
                            <th class="border border-gray-400 px-2 py-1 text-center w-16">DEC</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-900 font-medium">

                        <tr class="bg-gray-100">
                            <td colspan="14" class="border border-gray-400 px-2 py-1 font-bold">RENDEMEN</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">A_1 OER</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">21.40</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">21.32</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.91</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">19.95</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">19.93</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">19.94</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.56</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.37</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.12</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">A_2 KER</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.01</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.77</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.76</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.54</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.39</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.65</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.85</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.39</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.69</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td colspan="14" class="border border-gray-400 px-2 py-1 font-bold">LOSSES</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">B_1 OIL LOSSES</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">B_2 KERNEL LOSSES</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td colspan="14" class="border border-gray-400 px-2 py-1 font-bold">MUTU BUAH</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_1 MENTAH</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.71</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.84</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.38</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.42</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">6.09</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">6.67</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">6.65</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">7.30</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">8.44</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_2 KURANG MATANG</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_3 MATANG</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">88.20</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">88.45</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">89.98</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">89.38</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">89.22</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">88.68</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">88.90</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">88.21</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">86.99</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_4 LEWAT MATANG</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_5 JANJANG KOSONG</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">6.09</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.71</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.64</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.20</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.69</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.65</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.45</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.49</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.58</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_6 BUSUK</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="bg-[#d4c5de] font-bold">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_7 JUMLAH</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">100.00</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_8 T.PANJANG</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">15.51</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">15.08</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">16.35</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">17.40</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">14.81</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">18.97</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">22.75</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.63</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">21.81</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_9 DURA</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.86</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.91</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.09</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.60</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.32</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.49</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.44</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.39</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_10 KOTOR</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.46</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.25</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.32</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.04</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.12</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.69</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.78</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.78</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.62</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_11 RESTAN</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">30.20</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">27.89</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">34.62</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">33.29</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">38.85</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">43.01</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">40.86</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">36.07</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">28.62</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_12 HAMA</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">8.32</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">7.03</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">6.73</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">6.41</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.74</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.14</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.36</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.07</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.12</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_13 BASAH</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">7.76</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.92</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">11.57</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">34.57</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">32.67</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.87</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.90</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.27</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.78</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_14 PARTENOCARPIC</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.52</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.62</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.62</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.76</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.47</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.33</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.15</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.30</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.44</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_15 HARD BUNCH</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.56</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.57</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.76</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.67</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.25</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.18</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.69</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.53</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.21</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_16 SEGAR/LEBIH DARI 2 HARI</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">69.80</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">72.11</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">65.38</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">66.71</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">60.94</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">56.99</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">59.14</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">62.06</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">70.54</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_17 KUNING</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.55</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.60</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.66</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.76</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.98</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.35</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.17</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.87</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.43</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_18 KUNING ORANGE</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.11</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.15</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.93</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.43</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.69</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.57</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.35</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.08</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_19 ORANGE</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.44</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.42</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.44</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.79</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.55</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.67</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.63</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.53</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.41</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">C_20 BRONDOLAN</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.51</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.58</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.39</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.64</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">3.01</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.84</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.75</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.58</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">2.46</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                            <td class="border border-gray-400 px-2 py-1 text-center text-gray-400">-</td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td colspan="14" class="border border-gray-400 px-2 py-1 font-bold">ANALISA OER</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">A_1 OER</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">21.40</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">21.32</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.91</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">19.95</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">19.93</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">19.94</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.56</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.37</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">20.12</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">B_1 OIL LOSSES</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">1.28</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                        </tr>
                        <tr class="bg-gray-100">
                            <td colspan="14" class="border border-gray-400 px-2 py-1 font-bold">ANALISA KER</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">A_2 KER</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.01</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.77</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.76</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.54</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.39</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.65</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">4.85</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.39</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">5.69</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                        </tr>
                        <tr class="hover:bg-gray-50">
                            <td class="border border-gray-400 px-2 py-1 whitespace-nowrap">B_2 KERNEL LOSSES</td>
                            <td class="border border-gray-400 px-1 py-1 text-center">%</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">0.13</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                            <td class="border border-gray-400 px-2 py-1 text-right">#N/A</td>
                        </tr>                    </tbody>
                </table>
            </div>
            
            <!-- Excel-Like Charts Area -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6 p-4">
                <div class="border border-gray-400 p-2 bg-white">
                    <h3 class="text-center font-bold mb-4 text-base tracking-widest">ANALISA OER</h3>
                    <div class="h-64">
                        <canvas id="chartOer"></canvas>
                    </div>
                </div>
                <div class="border border-gray-400 p-2 bg-white">
                    <h3 class="text-center font-bold mb-4 text-base tracking-widest">ANALISA KER</h3>
                    <div class="h-64">
                        <canvas id="chartKer"></canvas>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const labels = ["JAN","FEB","MAR","APR","MAY","JUN","JUL","AUG","SEP","OCT","NOV","DEC"];
            
            // ANALISA OER
            const ctxOer = document.getElementById("chartOer").getContext("2d");
            new Chart(ctxOer, {
                type: "line",
                data: {
                    labels: labels,
                    datasets: [
                        { label: "OER", data: [21.40,21.32,20.91,19.95,19.93,19.94,20.56,20.37,20.12,null,null,null], borderColor: "#4f81bd", backgroundColor: "#4f81bd", pointStyle: "rect", pointRadius: 5 },
                        { label: "OIL LOSSES", data: [1.28,1.28,1.28,1.28,1.28,1.28,1.28,1.28,1.28,null,null,null], borderColor: "#c0504d", backgroundColor: "#c0504d", pointStyle: "rect", pointRadius: 5 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: "bottom", labels: { usePointStyle: true, boxWidth: 10 } } },
                    scales: {
                        y: { position: "left", min: 19.00, max: 22.00, grid: { color: "#d9d9d9" } },
                        y1: { position: "right", min: 1.27, max: 1.28, grid: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });

            // ANALISA KER
            const ctxKer = document.getElementById("chartKer").getContext("2d");
            new Chart(ctxKer, {
                type: "line",
                data: {
                    labels: labels,
                    datasets: [
                        { label: "KER", data: [5.01,4.77,4.76,4.54,4.39,4.65,4.85,5.39,5.69,null,null,null], borderColor: "#4f81bd", backgroundColor: "#4f81bd", pointStyle: "rect", pointRadius: 5 },
                        { label: "KERNEL LOSSES", data: [0.13,0.13,0.13,0.13,0.13,0.13,0.13,0.13,0.13,null,null,null], borderColor: "#c0504d", backgroundColor: "#c0504d", pointStyle: "rect", pointRadius: 5 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    plugins: { legend: { position: "bottom", labels: { usePointStyle: true, boxWidth: 10 } } },
                    scales: {
                        y: { position: "left", min: 1.00, max: 8.00, grid: { color: "#d9d9d9" } },
                        y1: { position: "right", min: 0.13, max: 0.13, grid: { display: false } },
                        x: { grid: { display: false } }
                    }
                }
            });
        });
    </script>
</x-app-layout>