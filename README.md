IsoDateTimeWithSecondsField
===========================

[![Tests](https://github.com/atk14/IsoDateTimeWithSecondsField/actions/workflows/tests.yml/badge.svg)](https://github.com/atk14/IsoDateTimeWithSecondsField/actions/workflows/tests.yml)

A form field validating that a value is a date and time in ISO format (`YYYY-mm-dd HH:ii:ss`). It is intended to be used in ATK14 Forms, typically for validating parameters of an API function.

A value containing just a date (`YYYY-mm-dd`) or a date and time without seconds (`YYYY-mm-dd HH:ii`) is also accepted; the cleaned value is always normalized to the full `YYYY-mm-dd HH:ii:ss` format, with missing time parts filled with zeros.

The date and time can be separated either by a space or by the ISO 8601 `T` separator (e.g. `2026-12-14T21:22:33`); the cleaned value always uses a space, regardless of which separator was used in the input.

Basic usage
-----------

In a form validating parameters of an API function:

    <?php
    // file: app/forms/api/orders/index_form.php
    class IndexForm extends OrdersForm {

      function set_up(){
        $this->add_field("processed_since", new IsoDateTimeWithSecondsField([
          "required" => false,
        ]));

        // other fields...
      }
    }

In the corresponding API controller:

    <?php
    // file: app/controllers/api/orders_controller.php
    class OrdersController extends ApiController {

      function index(){
        if(!$this->params->isEmpty() && ($d = $this->form->validate($this->params))){
          $orders = Order::FindAll([
            "conditions" => ["processed_at >= :processed_since"],
            "bind_ar" => [
              ":processed_since" => $d["processed_since"] ?: "1970-01-01 00:00:00",
            ],
          ]);

          // ...
        }
      }
    }

The cleaned value in `$d["processed_since"]` is a normalized ISO date-time string (`YYYY-mm-dd HH:ii:ss`), e.g. `"2026-12-14 00:00:00"`.

Special cases
-------------

It's possible to restrict the accepted range with `min_date` and `max_date`. Both accept a date or date-time string.

    $this->add_field("processed_since", new IsoDateTimeWithSecondsField([
      "min_date" => "2026-01-01",
      "max_date" => "2026-12-31 23:59:59"
    ]));

Installation
------------

Just use the Composer:

    cd path/to/your/atk14/project/
    composer require atk14/iso-date-time-with-seconds-field

    ln -s ../../vendor/atk14/iso-date-time-with-seconds-field/src/app/fields/iso_date_time_with_seconds_field.php app/fields/iso_date_time_with_seconds_field.php

License
-------

IsoDateTimeWithSecondsField is free software distributed [under the terms of the MIT license](http://www.opensource.org/licenses/mit-license)
