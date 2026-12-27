# DevKit 1.14.0 historical instruction-baseline recalibration

The main baseline is `b96a67f8ce2ed7dcd06bf16ac35c1330b36859f5`; the toolchain migration candidate was `cb61867a50c09dc9794e42d469e639e4a2130d56`, tree `8b66591d3a02eaa8109507eb9d3bf4142a851502`. The runtime source, Composer runtime manifest/lock and benchmark source are byte-identical between these revisions. No performance regression was introduced by the migration.

Both revisions were measured with the admitted KaririCode DevKit 1.14.0 PHAR (SHA-256 `02abb14ae870e1a0c11c337f031057e48ac8541bba5bc97f5600d2f0f260e86b`), historical PHP 8.4.28 from the authenticated Debian package index, and Valgrind 3.24.0. The methodology, workload, modes and 1% tolerance remain unchanged.

| Lane | Historical baseline | Main | Migration candidate | Main change | Candidate change |
| --- | ---: | ---: | ---: | ---: | ---: | ---: |
| OPcache | 12,963,970 | 13,113,123 | 13,112,833 | +1.1505% | +1.1483% |
| JIT | 13,096,303 | 13,150,380 | 13,150,250 | +0.4129% | +0.4119% |

The main branch already fails the historical OPcache tolerance. The candidate is no worse in either lane and GC counters are zero in both modes. The maintainer explicitly authorized controlled recalibration under these conditions only, not for source regressions.

The new reference was generated exclusively on a detached checkout of the exact main commit using `kcode --no-docker perf:cachegrind --update-baseline`. The refreshed OPcache and JIT baselines are 13,113,123 and 13,150,380, respectively. The generated file was copied unchanged to this candidate. The candidate must independently pass the refreshed reference before integration; the historical values and measurements above are retained for auditability.
