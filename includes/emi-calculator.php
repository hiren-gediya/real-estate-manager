<?php
if (!defined('ABSPATH')) {
    exit;
}
// EMI Calculator Shortcode
function emi_calculator_shortcode()
{
    ob_start(); ?>
    <div id="emi-calculator" class="emi-calculator">
        <h2 class="emi-calculator-title"><?php esc_html_e('EMI Calculator', 'real-estate-manager'); ?></h2>

        <form id="emi-form" class="emi-form">
            <div class="emi-field">
                <label for="principal-input"><?php esc_html_e('Principal Amount:', 'real-estate-manager'); ?></label>
                <input type="number" id="principal-input" name="principal-input" step="" min="" max="10000000" required
                    placeholder="Enter principal amount">
            </div>

            <div class="emi-field">
                <label for="interest"><?php esc_html_e('Interest Rate (% per annum):', 'real-estate-manager'); ?></label>
                <input type="number" id="interest" name="interest" step="0.1" min="0.1" max="30" required
                    placeholder="Enter interest rate">
            </div>

            <div class="emi-field emi-tenure">
                <div>
                    <label for="years"><?php esc_html_e('Years:', 'real-estate-manager'); ?></label>
                    <input type="number" id="years" name="years" min="0" required placeholder="Years">
                </div>
                <div>
                    <label for="months"><?php esc_html_e('Months:', 'real-estate-manager'); ?></label>
                    <input type="number" id="months" name="months" min="0" placeholder="Months">
                </div>
            </div>

            <div class="emi-field">
                <label for="calc-type"><?php esc_html_e('Calculation Type:', 'real-estate-manager'); ?></label>
                <select id="calc-type" name="calc-type">
                    <option value="compound" selected><?php esc_html_e('Compound Interest (EMI)', 'real-estate-manager'); ?>
                    </option>
                    <option value="simple"><?php esc_html_e('Simple Interest', 'real-estate-manager'); ?></option>
                </select>
            </div>

            <button type="submit" class="emi-submit"><?php esc_html_e('Calculate', 'real-estate-manager'); ?></button>
        </form>

        <div id="emi-result" class="emi-result">
            <h3><?php esc_html_e('Calculation Results', 'real-estate-manager'); ?></h3>
            <div id="result-details"></div>
        </div>

        <div id="chart-container" class="emi-chart-container">
            <canvas id="emi-chart" width="200" height="200"></canvas>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('emi-form');
            const resultDiv = document.getElementById('emi-result');
            const chartContainer = document.getElementById('chart-container');
            let chart = null;

            form.addEventListener('submit', function (e) {
                e.preventDefault();

                const principal = parseFloat(document.getElementById('principal-input').value);
                const interestRate = parseFloat(document.getElementById('interest').value);
                const years = parseInt(document.getElementById('years').value) || 0;
                const months = parseInt(document.getElementById('months').value) || 0;
                const calcType = document.getElementById('calc-type').value;

                const totalMonths = (years * 12) + months;
                if (totalMonths === 0) {
                    alert('Please enter a valid loan tenure.');
                    return;
                }

                let emi, totalAmount, totalInterest;

                if (calcType === 'compound') {
                    // Compound Interest EMI Formula
                    const monthlyInterest = interestRate / 100 / 12;
                    if (monthlyInterest === 0) {
                        emi = principal / totalMonths;
                        totalAmount = principal;
                        totalInterest = 0;
                    } else {
                        emi = (principal * monthlyInterest * Math.pow(1 + monthlyInterest, totalMonths)) /
                            (Math.pow(1 + monthlyInterest, totalMonths) - 1);
                        totalAmount = emi * totalMonths;
                        totalInterest = totalAmount - principal;
                    }
                } else {
                    // Simple Interest Calculation
                    const timeInYears = totalMonths / 12;
                    totalInterest = (principal * interestRate * timeInYears) / 100;
                    totalAmount = principal + totalInterest;
                    emi = totalAmount / totalMonths;
                }

                // Display results
                const resultDetails = document.getElementById('result-details');
                resultDetails.innerHTML = `
                    <p><strong>Principal Amount:</strong> ₹${principal.toLocaleString()}</p>
                    <p><strong>Interest Rate:</strong> ${interestRate}% per annum</p>
                    <p><strong>Loan Tenure:</strong> ${years} years ${months} months (${totalMonths} months)</p>
                    <p><strong>Calculation Type:</strong> ${calcType === 'compound' ? 'Compound Interest (EMI)' : 'Simple Interest'}</p>
                    <p><strong>Monthly EMI:</strong> ₹${emi.toFixed(2)}</p>
                    <p><strong>Total Interest Payable:</strong> ₹${totalInterest.toFixed(1)}</p>
                    <p><strong>Total Amount Payable:</strong> ₹${totalAmount.toFixed(1)}</p>
                `;

                resultDiv.style.display = 'block';
                chartContainer.style.display = 'block';

                // Create or update pie chart
                const ctx = document.getElementById('emi-chart').getContext('2d');
                if (chart) chart.destroy();

                chart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Principal Amount', 'Total Interest', 'Total Amount', 'Monthly EMI'],
                        datasets: [{
                            data: [principal, totalInterest, totalAmount, emi],
                            backgroundColor: ['#36A2EB', '#FF6384', '#FFCE56', '#4BC0C0'],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: { position: 'top' },
                            tooltip: {
                                callbacks: {
                                    label: function (context) {
                                        const label = context.label || '';
                                        const value = context.raw;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = ((value / total) * 100).toFixed(1);
                                        return `${label}: ₹${value.toLocaleString()} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            });
        });
    </script>
    <?php
    return ob_get_clean();
}
add_shortcode('emi_calculator', 'emi_calculator_shortcode');
