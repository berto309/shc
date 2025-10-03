<div class="table-responsive">
    <table id="example1" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="white-space: nowrap">Bill Generated Date</th>
                <th style="white-space: nowrap">Inv No</th>
                <th style="white-space: nowrap">Account No</th>
                <th style="white-space: nowrap">File No</th>
                <th style="white-space: nowrap">Owner name/Lesee</th>
                <th style="white-space: nowrap">Contact</th>
                <th style="white-space: nowrap">Bill Amount</th>
                <th style="white-space: nowrap">Discount</th>
                <th style="white-space: nowrap">Penalty</th>
                <th style="white-space: nowrap">Paid Amount </th>
                <th style="white-space: nowrap">Outstanding Amount</th>
                <th style="white-space: nowrap">Bill Year</th>
                <th style="white-space: nowrap">Bill Type</th>
                <th style="white-space: nowrap">Bill Due Date</th>
                <th style="white-space: nowrap">Rate</th>
                <th style="white-space: nowrap">Class</th>
                <th style="white-space: nowrap">Plot Size (Acres)</th>
                <th style="white-space: nowrap">No of Years</th>
                <th style="white-space: nowrap">Rate Multiplier</th>
                <th style="white-space: nowrap">Username</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($invoices as $invoice):?>
            <tr>
                <td style="white-space: nowrap;">
                    <?= (new Date($invoice['bill_generated_date']))->format('d-M-Y H:i:s') ?></td>
                <td style="white-space: nowrap;">
                    <a href="../../pages/billings/bill-details.php?id=<?= $invoice['inv_no'] ?>"
                        class="text-primary underline">
                        <?= $invoice['inv_no'] ?>
                    </a>
                </td>
                <td style="white-space: nowrap;"><?= $invoice['account_no'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['file_no'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['client'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['client_contact'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['bill_amount'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['discount'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['penalty'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['paid_amount'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['out_amt'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['bill_year'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['bill_type'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['bill_due_date'] ?? null ?></td>
                <td style="white-space: nowrap;"><?= $invoice['rate'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['class'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['plot_size'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['no_of_years'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['rate_multiplier'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['created_by'] ?></td>
            </tr>
            <?php endforeach;?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2" class="text-right">Total Bill Amount: </th>
                <td colspan="7">0</td>
            </tr>
            <tr>
                <th colspan="2" class="text-right">Total Bill Amount: </th>
                <td colspan="7">0</td>
            </tr>





        </tfoot>
    </table>
</div>
