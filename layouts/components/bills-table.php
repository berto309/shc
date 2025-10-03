<table class="min-w-full leading-normal">
                        <thead>
                            <tr>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Inv No
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Account No
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    File No
                                </th>
                                <th 
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Owner name/Lesee
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Contact
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill Amount
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Discount
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Penalty
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Paid Amount
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Outstanding Amount
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill year
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill Type
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill Due Date
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Rate
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Class
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Plot Size (acres)
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    No of Years
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Rate Multiplier
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Username
                                </th>
                                <th
                                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-center text-xs font-semibold text-[#1B98B0] uppercase tracking-wider text-nowrap">
                                    Bill Generated Date
                                </th>
                            </tr>
                        </thead>
                        <tbody id="table-body">
                            <!-- Invoice Table data goes here -->
                            <template x-if="!loading && data.length === 0">
                                <td colspan="20" class="text-center py-4" x-text="search ? 'No Results' : 'No Data'">
                                </td>
                            </template>
                            <template x-for="invoice in data">
                                <tr>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center">
                                        <a :href="`./bill-details.php?id=${invoice.inv_no}`"
                                            class="text-blue-600 underline hover:text-blue-800"
                                            x-text="invoice.inv_no">
                                        </a>
                                    </td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center whitespace-nowrap"><span
                                            x-text="invoice.account_no"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.file_no"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.client"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.client_contact"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.bill_amount"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.discount"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.penalty"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.paid_amount"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.outstanding_amount"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.bill_year"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center whitespace-nowrap"><span
                                            x-text="invoice.bill_type"></span>
                                    <td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.rate"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.class"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.plot_size"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.no_of_years"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.rate_multiplier"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.created_by"></span></td>
                                    <td class="px-5 py-3 border-b border-gray-200 bg-white text-sm text-center"><span
                                            x-text="invoice.bill_generated_date"></span></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>