<div class="table-responsive">
										  <table id="example1" class="table table-bordered table-striped">
											<thead>
												<tr>
                                                                <th style="white-space:nowrap">
                                                    Action
                                                </th> 
                                                <th style="white-space:nowrap">
                                                    Bill 
                                                </th> 
                                                <th style="white-space:nowrap">
                                                    Bill Type
                                                </th> 
                                                <th style="white-space:nowrap">
                                                    Amount (GHS)
                                                </th> 
                                                <th style="white-space:nowrap">
                                                   Status
                                                </th> 
                                                
                                                <th style="white-space:nowrap">
                                                    Payer name
                                                </th>

                                                <th style="white-space:nowrap">
                                                    Transaction Id
                                                </th>
                                                <th style="white-space:nowrap">
                                                    Date
                                                </th>
                                                <th style="white-space:nowrap">
                                                    Cashier
                                                </th>
                                            
                                                <th style="white-space:nowrap">
                                                    Payment source
                                                </th>
                                                <th style="white-space:nowrap">
                                                    Payment mode
                                                </th>
                                                <th style="white-space:nowrap">
                                                    Payment type
                                                </th>
                                            
                                                <th style="white-space:nowrap">
                                                    Transaction Channel
                                                </th>
												</tr>
											</thead>
											<tbody>
												<?php foreach ($billPayments as $payment):?>
												<tr>
													<td style="white-space: nowrap;">
                                                        <a href="./receipt.php?id=<?= $payment['billing_id'] ?>"
                                                            class="text-primary underline">
                                                            View Receipt
                                                        </a>
                                                    </td>
													<td style="white-space: nowrap;">
                                                    <a href="./bill-details.php?id=<?= $payment['inv_no'] ?>"
                                                            class="text-primary underline">
                                                            <?= $payment['inv_no'] ?>
                                                        </a>
                                                    </td>
													<td style="white-space: nowrap;"><?=$payment['bill_type'];?></td>
													<td style="white-space: nowrap;"><?=$payment['amount'];?></td>
													<td style="white-space: nowrap;"><?= $payment['payment_status'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['paid_by'] === 'Self' ? $payment['client'] : $payment['payer_name'] - $payment['payer_contact'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['transaction_id'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['payment_date'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['cashier'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['payment_source'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['payment_mode'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['payment_type'] ?></td>
													<td style="white-space: nowrap;"><?= $payment['transaction_channel']  ?></td>
												</tr>
												<?php endforeach;?>
											 </tbody>
										    </table>
										</div>