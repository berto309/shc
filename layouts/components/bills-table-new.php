<div class="table-responsive">
    <table id="bills" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th style="white-space: nowrap">Bill Generated Date</th>
                <th style="white-space: nowrap">Bill No</th>
                <th style="white-space: nowrap">Type of Bill</th>
                <th style="white-space: nowrap">Billing Type</th>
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
                <td style="white-space: nowrap;"><?= convertDateGMT($invoice['bill_generated_date']) ?></td>
                <?php if(can(ALL_BILLS) || can(ONETIME_BILL_GENERATION) || can(DEFAULTERS) || can(VIEW_ESTATE_PROPERTY) || can(BATCH_BILL_GENERATION)):?>
                <td style="white-space: nowrap;">
                    <a href="../../pages/billings/bill-details.php?id=<?= $invoice['inv_no'] ?>" target="_blank"
                        class="text-primary underline">
                        <?= $invoice['inv_no'] ?>
                    </a>
                </td>
                <?php else: ?>
                <td style="white-space: nowrap;">
                    <?= $invoice['inv_no'] ?>
                </td>
                <?php endif ?>
                <td style="white-space: nowrap; text-transform:uppercase">
                    <?= is_null($invoice['consolidated_batchid']) ? 'SINGLE' : 'CONSOLIDATED' ?></td>
                <td style="white-space: nowrap; text-transform:uppercase"><?= $invoice['billing_type'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['account_no'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['file_no'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['client'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['client_contact'] ?></td>
                <td style="white-space: nowrap;"><?= roundOff($invoice['bill_amount']) ?></td>
                <td style="white-space: nowrap;"><?= roundOff($invoice['discount']) ?></td>
                <td style="white-space: nowrap;"><?= roundOff($invoice['penalty']) ?></td>
                <td style="white-space: nowrap;"><?= roundOff($invoice['paid_amount']) ?></td>
                <td style="white-space: nowrap;"><?= roundOff($invoice['out_amt']) ?></td>
                <?php if(!is_null($invoice['to_year'])): ?>
                <td style="white-space: nowrap;"><?= $invoice['from_year'] ?> - <?= $invoice['to_year'] ?></td>
                <?php else:?>
                <td style="white-space: nowrap;"><?= $invoice['bill_year'] ?></td>
                <?php endif ?>
                <td style="white-space: nowrap;"><?= $invoice['bill_type'] ?></td>
                <td style="white-space: nowrap;">
                    <?= $invoice['bill_due_date'] ? convertDateReg($invoice['bill_due_date']) : null ?></td>
                <td style="white-space: nowrap;"><?= roundOff($invoice['rate']) ?></td>
                <td style="white-space: nowrap;"><?= $invoice['class'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['plot_size'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['no_of_years'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['rate_multiplier'] ?></td>
                <td style="white-space: nowrap;"><?= $invoice['created_by'] ?></td>
            </tr>
            <?php endforeach;?>
        </tbody>
    </table>
</div>
